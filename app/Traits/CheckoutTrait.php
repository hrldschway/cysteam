<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Models\CartItem;
use App\Models\CartItemInventory;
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

trait CheckoutTrait
{
    use GeneralInventorable, CartItemInventorable, CompletePosCart;

    private function createFloatingInventory(CartItem $cartItem, Item $item, $floatingInventoryQuantity)
    {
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
        $inventory = Inventory::firstOrNew([
            'item_id' => $item->id,
            'floating_inventory_id' => $floatingInventory->id,
            'quantity' => $floatingInventory->quantity,
        ]);
        $inventory->item_id = $item->id;
        $inventory->floating_inventory_id = $floatingInventory->id;
        $inventory->purchase_price = 0;
        $inventory->quantity = $floatingInventory->quantity;
        $inventory->state = InventoryState::DRAFT;
        $inventory->save();

        $this->createCartItemInventory($cartItem, $inventory, $item);        
    }

    public function createCartItemInventory(CartItem $cartItem, Inventory $inventory, Item $item)
    {
        $cartItemInventory = CartItemInventory::firstOrNew([
            'cart_item_id' => $cartItem->id,
            'inventory_id' => $inventory->id,
            'item_id' => $item->id
        ]);
        $cartItemInventory->quantity = $inventory->quantity;
        $cartItemInventory->save();

        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT, $inventory->quantity, $item->id);
    }

    public function checkInventory(CartItem $cartItem) 
    {
        if($cartItem->item->item_type == ItemType::RENTAL
            || $cartItem->item->item_type == ItemType::SERVICES) {
            return;
        }

        DB::transaction(function() use($cartItem) {
            $floatingQuantity = $cartItem->quantity - $cartItem->item->total_inventory;

            if($cartItem->quantity > $cartItem->item->total_inventory) {
                if($cartItem->item->is_promo) {
                    foreach($cartItem->item->promoItems as $promoItem) {
                        $promoItemFloatingQuantity = $promoItem->pivot->quantity * $floatingQuantity;
                        $this->createFloatingInventory($cartItem, $promoItem, $promoItemFloatingQuantity);

												$inventories = $this->getItemInventories($promoItem);
                        $promoItemFloatingQuantity = $promoItem->pivot->quantity * $floatingQuantity;
                        $this->assignInventories($cartItem, $inventories, $promoItemFloatingQuantity, $promoItem->id);
                    }
                } else {
                    $this->createFloatingInventory($cartItem, $cartItem->item, $floatingQuantity);

										$inventories = $this->getItemInventories($cartItem->item);
                    $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
                }
            } else {
                if($cartItem->item->is_promo) {
                    foreach($cartItem->item->promoItems as $promoItem) {
                        $inventories = $this->getItemInventories($promoItem);
                        $promoItemFloatingQuantity = $promoItem->pivot->quantity * $floatingQuantity;
                        $this->assignInventories($cartItem, $inventories, $promoItemFloatingQuantity, $promoItem->id);
                    }
                } else {
                    $inventories = $this->getItemInventories($cartItem->item);
                    $this->assignInventories($cartItem, $inventories, $cartItem->quantity, $cartItem->item->id);
                }    
            }
        });
    }

	public function processCart($cart) {
		$newCart = new Cart();
        $newCart->user_id = $cart['user_id'];
        $newCart->customer_id = $cart['customer_id'];

        $salesDiscount = 0;
        foreach ($cart['sales']['discounts'] as $discount) {
            $salesDiscount += $discount['discount'];
            $newCart->discount = $salesDiscount;
            $newCart->sales_discount = $discount['sales_discount'] ?? 0;
            $newCart->is_sales_discount_percentage = $discount['is_percentage'] ?? 0;
        }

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

        $newCart->gross_amount = $cart['sales']['gross_amount']; // Non vatable
        $newCart->vat_amount = $cart['sales']['vat_amount'];
        $newCart->total_sales = $cart['sales']['total_sales'];

        $newCart->state = CartState::DRAFT;
        $newCart->pos_state = PosState::VALIDATION;
        $newCart->module = CartModule::POS_APP;

        $newCart->save();

        foreach ($cart['items'] as $item) {
            $cartItem = new CartItem();
            $cartItem->cart_id = $newCart->id;
            $cartItem->item_id = $item['id'];
            $cartItem->quantity = $item['quantity'];
            $cartItem->price = $item['price'];
            $cartItem->item_discount = $item['item_discount']; // Todo: based on percentage or fixed
            $cartItem->is_item_discount_percentage = 0;
            $cartItem->discount = $item['item_discount']; // Todo: Computed discount
            $cartItem->save();

            $this->checkInventory($cartItem);
        }

        // Complete cart transaction
        $this->completeCart($newCart);
	}
}