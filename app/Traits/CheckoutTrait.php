<?php

namespace App\Traits;

use App\Enums\ItemType;
use App\Models\CartItem;
use App\Traits\CompletePosCart;
use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Enums\CartState;
use App\Enums\CollectionTransactionType;
use App\Enums\ModeOfPayment;
use App\Enums\PaymentType;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\ModifierItem;
use App\Models\Payment;
use NumberFormatter;

trait CheckoutTrait
{
	use GeneralInventorable, CartItemInventorable, CompletePosCart, ItemCostTrait, FloatingInventoryTrait;
	// Todo: ilipat
	public function processCart($cart)
	{
		$isExist = Cart::where('document_id', $cart['documentId'])->first();

		if ($isExist) {
			return [
				"cartId" => $isExist->id,
				"items" => []
			];
		}

		$newCart = new Cart();
		$newCart->user_id = $cart['user_id'];
		$newCart->salesman_id = $cart['user_id'];

		// Todo: temporary lang ito dahil sa mga users na gamit pa rin yung old app version
        if (isset($cart['customer'])) {
            $customer = $this->getCustomer($cart);
			$newCart->customer_id = object_get($customer, 'id', null);
        }

		// Todo: temporary lang ito dahil sa mga users na gamit pa rin yung old app version
		if (isset($cart['customer_id'])) {
			$newCart->customer_id = $cart['customer_id'] ?? null;
        }

		$newCart->trucking_id = $cart['trucking_id'] ?? null;
		$newCart->reference_number = $cart['reference_number'];
		$newCart->receipt_date = date('Y-m-d H:i:s', round($cart['created_at'] / 1000));
		$newCart->payment_type = ucfirst($cart['payment']['payment_type']);

		if ($newCart->payment_type == CartPaymentType::CHEQUE) {
			$newCart->bank = $cart['payment']['bank_name'];
			$newCart->cheque = $cart['payment']['check_number'];
			$newCart->cash = $cart['payment']['amount'];
		}

		if ($newCart->payment_type == CartPaymentType::CASH) {
			$newCart->cash = $cart['payment']['amount'];
			$newCart->change = $cart['payment']['change'] ?? 0;
		}

		if ($newCart->payment_type == CartPaymentType::CREDIT) {
			$newCart->cash = 0;
			$newCart->change = 0;
		}

		$newCart->gross_amount = $cart['sales']['gross_amount'];
		$newCart->total_sales = $cart['sales']['total_sales'];

		$newCart->vat_amount = 0;
		$newCart->vatable_sales = 0;

		if (env('VATABLE') == 1) {
			$newCart->vat_amount = $cart['sales']['vat_amount'];
			$newCart->vatable_sales = $cart['sales']['total_sales'] - $cart['sales']['vat_amount'];
		}

		$newCart->state = CartState::DRAFT;
		$newCart->pos_state = PosState::VALIDATION;
		$newCart->module = CartModule::POS_APP;
		
		if($cart['payment'] && isset($cart['payment']['split_payments'])) {
			$newCart->split_payments = json_encode($cart['payment']['split_payments']);
		}

		$newCart->save();

		$totalCostOfSales = 0;
		$totalItemDiscount = 0;

		$i = 0;
		foreach ($cart['items'] as $item) {
			$cartItem = new CartItem();
			$cartItem->cart_id = $newCart->id;
			$cartItem->item_id = $item['id'];
			$cartItem->quantity = $item['quantity'];
			$cartItem->price = floatval($item['price']);
			$cartItem->item_discount = $item['item_discount'];
			$cartItem->is_item_discount_percentage = 0; // Todo: check ito
			$cartItem->discount = $item['item_discount'] * $item['quantity'];
			$cartItem->receipt_date = $newCart->receipt_date;
			$cartItem->total_amount = ($item['quantity'] * $item['price_with_tax']) - $cartItem->discount;
			$cartItem->save();

			// Check inventory, create floating inventory if has needed
			$this->checkInventory($cartItem);

			if (array_key_exists('variant', $item)) {
				$itemVariantCost = $this->getItemVariantCost($cartItem, $item['id'], $item['variant']['id']);
			}

			if (array_key_exists('modifier_items', $item)) {
				foreach ($item['modifier_items'] as $itemModifier) {
					$modifierItem = ModifierItem::find($itemModifier['id']);
					$this->processModifierItem($cartItem, $modifierItem);
				}
			}

			// Get item cost
			$cost = $this->getCartItemCostOfSales($cartItem);
			$cartItem->cost_of_sales = $cost['cartItemCostOfSales'];
			$cartItem->cost = $cost['cartItemCost'];

			if (array_key_exists('variant', $item) || array_key_exists('modifier_items', $item)) {
				$cartItem->cost_of_sales = ($cost['cartItemCostOfSales'] + $itemVariantCost);
				if ($cartItem->quantity > 0) {
					$cartItem->cost = $cartItem->cost_of_sales / $cartItem->quantity;
				}else{
					$cartItem->cost = 0;
				}
			}

			$cartItem->gross_profit = ($cartItem->quantity  * $item['price_with_tax']) - $cartItem->cost_of_sales;

			$cartItem->save();

			$totalCostOfSales += $cartItem->cost_of_sales;
			$totalItemDiscount += $cartItem->discount;

			$cart['items'][$i]['cartItemId'] = $cartItem->id; // get item id
			$i++;
		}

		// Update cart
		$newCart->discount = $cart['sales']['discount'] ?? 0;
		$newCart->cost_of_sales = $totalCostOfSales;
		$newCart->total_item_discount = $totalItemDiscount;
		$newCart->gross_profit = $newCart->total_sales - $totalCostOfSales;
		$newCart->document_id = $cart['documentId'];
		$newCart->save();

		// Check if cart is credit and has partial amount payment 
		// then create a Payment to backend.
		if ($newCart->payment_type == CartPaymentType::CREDIT) {
			$this->processCreditCollection($cart, $newCart);
		}

		// Complete cart transaction & generate receipts
		$this->completeCart($newCart);

		return [
			"cartId" => $newCart->id,
			"items" => $cart['items']
		];
	}

	public function checkInventory(CartItem $cartItem)
	{
		if (
			$cartItem->item->item_type == ItemType::RENTAL
			|| $cartItem->item->item_type == ItemType::SERVICES
		) {
			return;
		}

		$floatingInventoryQuantity = $cartItem->item->total_inventory - $cartItem->quantity;
		if ($floatingInventoryQuantity < 0) {
			$this->createFloatingInventory($cartItem, $cartItem->item, $floatingInventoryQuantity);
		}

		$inventories = $this->getItemInventories($cartItem->item);
		$this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);

		// Todo: handle promo items
		// DB::transaction(function() use($cartItem) {
		// create floating inventory
		// if($cartItem->quantity > $cartItem->item->total_inventory) {
		//     if($cartItem->item->is_promo) {
		//         foreach($cartItem->item->promoItems as $promoItem) {
		//             $promoItemFloatingQuantity = $promoItem->pivot->quantity * $floatingQuantity;
		//             $this->createFloatingInventory($cartItem, $promoItem, $promoItemFloatingQuantity);

		//             $inventories = $this->getItemInventories($promoItem);
		//             $this->assignInventories($cartItem, $inventories, $promoItemFloatingQuantity, $promoItem->id);
		//         }
		//     } else {
		//         $this->createFloatingInventory($cartItem, $cartItem->item, $floatingQuantity);

		//         $inventories = $this->getItemInventories($cartItem->item);
		//         $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
		//     }
		// } else {
		//     if($cartItem->item->is_promo) {
		//         foreach($cartItem->item->promoItems as $promoItem) {
		//             $inventories = $this->getItemInventories($promoItem);
		//             $promoItemFloatingQuantity = $promoItem->pivot->quantity * $floatingQuantity;
		//             $this->assignInventories($cartItem, $inventories, $promoItemFloatingQuantity, $promoItem->id);
		//         }
		//     } else {
		// 		Log::warning("message");
		// $inventories = $this->getItemInventories($cartItem->item);
		// $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
		//     }
		// }
		// });
	}

	protected function getCustomer($cartObject)
	{
		$customer = Customer::where('document_id', $cartObject['customer']['document_id'])
			->orWhere('id', $cartObject['customer']['document_id'])->first();
		$hasCustomerInfo = $cartObject['customer']['name'] && $cartObject['customer']['document_id'];
		if (!$customer && $hasCustomerInfo) {
			$customer = new Customer([
				'document_id' => $cartObject['customer']['document_id'],
				'company' => $cartObject['customer']['name'],
				'personnel_name' => $cartObject['customer']['name'],
				'contact_number' => $cartObject['customer']['contact_no'],
				'email' => $cartObject['customer']['email'],
				'mode_of_payment' => ModeOfPayment::CASH,
			]);
			$customer->save();
		}
		return $customer;
	}

	public function processCreditCollection($firestoreCart, Cart $cart)
	{
		$customer = Customer::find($cart->customer_id);
		if ($customer) {
			$collection = Collection::firstOrCreate([
				'customer_id' => $customer->id
			]);

			$collectionTransaction = CollectionTransaction::where('collection_id', $collection->id)
				->where('source_type', Cart::class)->where('source_id', $cart->id)->first();

			// Todo: Install PECL intl PHP extension to generate number amount to words.
			// $numberToWords = new NumberFormatter("en", NumberFormatter::SPELLOUT);
			// $numberToWords->setTextAttribute(NumberFormatter::DEFAULT_RULESET, "%spellout-numbering-verbose");
			// $amountToWords = $numberToWords->format(floatval($firestoreCart['payment']['partial_amount']));
			// $amountToWords .= ($firestoreCart['payment']['partial_amount'] > 1) ? ' pesos' : ' peso';

			if($collectionTransaction) {
				$payment = new Payment([
					'customer_id' => $cart->customer_id,
					'user_id' => $cart->user_id,
					'collection_transaction_id' => $collectionTransaction->id,
					'amount' => floatval($firestoreCart['payment']['partial_amount']),
					'amount_to_words' => floatval($firestoreCart['payment']['partial_amount']),
					'payment_for' => 'partial payment',
					'payment_type' => PaymentType::CASH,
					'date' => date('Y-m-d', strtotime($firestoreCart['receipt_date'])),
				]);
				$payment->save();
			}
		}
	}
}
