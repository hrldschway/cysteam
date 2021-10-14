<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Inventory;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use App\Traits\CompletePosCart;
use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Enums\CartState;
use App\Models\Cart;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use Illuminate\Support\Facades\Log;

trait CheckoutTrait
{
    use GeneralInventorable, CartItemInventorable, CompletePosCart;
    // Todo: ilipat
    public function processCart($cart)
    {
        $newCart = new Cart();
        $newCart->user_id = $cart['user_id'];
        $newCart->salesman_id = $cart['user_id'];
        $newCart->customer_id = $cart['customer_id'];
        $newCart->reference_number = $cart['reference_number'];
        $newCart->receipt_date = date('Y-m-d H:i:s', round($cart['created_at']/1000));
        $newCart->payment_type = ucfirst($cart['payment']['payment_type']);

        if ($newCart->payment_type == CartPaymentType::CHEQUE) {
            $newCart->bank = $cart['payment']['bank_name'];
            $newCart->cheque = $cart['payment']['check_number'];
            $newCart->cash = $cart['payment']['amount'];
        }

        if ($newCart->payment_type == CartPaymentType::CASH) {
            $newCart->cash = $cart['payment']['amount'];
            $newCart->change = $cart['payment']['change'];
        }

        if ($newCart->payment_type == CartPaymentType::CREDIT) {
            $newCart->cash = 0;
            $newCart->change = 0;
        }

        $newCart->gross_amount = $cart['sales']['gross_amount'];
        $newCart->total_sales = $cart['sales']['total_sales'];

		if (env('VATABLE') == 1) {
			$newCart->vat_amount = $cart['sales']['vat_amount'];
			$newCart->vatable_sales = $cart['sales']['total_sales'] - $cart['sales']['vat_amount'];
		}else{
			$newCart->vat_amount = 0;
			$newCart->vatable_sales = 0;
		}
				
        $newCart->state = CartState::DRAFT;
        $newCart->pos_state = PosState::VALIDATION;
        $newCart->module = CartModule::POS_APP;

        $newCart->save();

        $totalCostOfSales = 0;
        $totalItemDiscount = 0;

        // dump($cart['items']);

        foreach ($cart['items'] as $item) {
            $cartItem = new CartItem();
            $cartItem->cart_id = $newCart->id;
            $cartItem->item_id = $item['id'];
            $cartItem->quantity = $item['quantity'];
            $cartItem->price = floatval($item['price']);
            $cartItem->item_discount = $item['item_discount']; // Todo: based on percentage or fixed
            $cartItem->is_item_discount_percentage = 0;
            $cartItem->discount = $item['item_discount'];
            $cartItem->receipt_date = $newCart->receipt_date;
            $cartItem->total_amount = $item['quantity'] * $item['price_with_tax'];
            $cartItem->save();

            // Check inventory, create floating inventory if has needed
            $this->checkInventory($cartItem);

            // dump($item);
            // dump('-----------');

            $itemCost = 0;
            if (array_key_exists('variant', $item)) {
                // dump($item['variant']);
                // $itemIngredient = $catItem->item->itemIngredients()->where('variant_id')

                $product = Item::find($item['id']);
                // dump($product);

                $itemVariant = $product->itemVariants()->where('id', $item['variant']['id'])->first();
                // dump($itemVariant->id);
                
                $itemIngredients = ItemIngredient::where('item_variant_id', $itemVariant->id)->get();
                // dump($itemIngredients);

                foreach ($itemIngredients as $itemIngredient) {
                    // dump($itemIngredient->ingredient);
                    // dump($itemIngredient->cost);

                    $itemCost += $itemIngredient->cost;
                    
                    if ($itemIngredient->cost == null && $itemIngredient->ingredient->inventories->isNotEmpty()) {
                        // dump($itemIngredient->ingredient->name);

                        $inventories = $this->getItemInventories($itemIngredient->ingredient);
                        $inventory = $inventories->first();

                        // $inventory = $itemIngredient->ingredient->inventories()->where('purchase_price', '!=', 0)
                        //                 ->where('quantity', '>', 0)
                        //                 ->orderByDesc('id')->latest()->get()->first();
                        // dump($inventory);
                        
                        if ($inventory) {
                            $itemCost += $inventory->purchase_price * $itemIngredient->quantity;
                        }
                    }
                    // dump($itemCost);
                }
            }

            // Get item cost
            $cost = $this->getCartItemCostOfSales($cartItem);
            $cartItem->cost_of_sales = $cost['cartItemCostOfSales'] + $itemCost;
            $cartItem->cost = $cost['cartItemCost'] + $itemCost;
            $cartItem->gross_profit = ($cartItem->quantity  * $item['price_with_tax']) - $cartItem->cost_of_sales;

            $cartItem->save();

            $totalCostOfSales += $cartItem->cost_of_sales;
            $totalItemDiscount += $cartItem->discount;
        }
        // dd('wtf');

        $salesDiscount = 0;
        foreach ($cart['sales']['discounts'] as $discount) {
            $salesDiscount += $discount['discount'];
            $newCart->discount = $salesDiscount;
            $newCart->sales_discount = $discount['sales_discount'] ?? 0;
            $newCart->is_sales_discount_percentage = $discount['is_percentage'] ?? 0;
        }

        // Update cart
        $newCart->cost_of_sales = $totalCostOfSales;
        $newCart->total_item_discount = $totalItemDiscount;
        $newCart->gross_profit = $newCart->total_sales - $totalCostOfSales;
        $newCart->save();

        // Complete cart transaction & generate receipts
        $this->completeCart($newCart);
    }

    public function checkInventory(CartItem $cartItem)
    {
        if ($cartItem->item->item_type == ItemType::RENTAL
            || $cartItem->item->item_type == ItemType::SERVICES) {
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

    private function createFloatingInventory(CartItem $cartItem, Item $item, $floatingInventoryQuantity)
    {
        $floatingInventoryQuantity = abs($floatingInventoryQuantity); // convert negative to positive
        // Todo: Why firstOrNew?
        $floatingInventory = FloatingInventory::firstOrNew([
            'cart_id' => $cartItem->cart_id,
            'cart_item_id' => $cartItem->id,
            'quantity' => $floatingInventoryQuantity,
        ]);
        $floatingInventory->cart_id = $cartItem->cart_id;
        $floatingInventory->cart_item_id = $cartItem->id;
        $floatingInventory->quantity = $floatingInventoryQuantity;
        $floatingInventory->save();

        $this->createInventory($item, $floatingInventory, $cartItem);
    }

    private function createInventory(Item $item, FloatingInventory $floatingInventory, CartItem $cartItem)
    {
        // Todo: Why firstOrNew?
        $inventory = Inventory::firstOrNew([
            'item_id' => $item->id,
            'floating_inventory_id' => $floatingInventory->id,
            'quantity' => $floatingInventory->quantity,
        ]);
        $inventory->item_id = $item->id;
        $inventory->source_type = get_class($floatingInventory);
        $inventory->source_id = $floatingInventory->id;
        $inventory->purchase_price = 0;
        $inventory->quantity = $floatingInventory->quantity;
        $inventory->state = InventoryState::PUBLISHED;
        $inventory->save();
        
        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT, $inventory->quantity, $item->id);
    }
}
