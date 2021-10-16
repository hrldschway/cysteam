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
use App\Models\ModifierItem;
use Illuminate\Support\Facades\Log;

trait CheckoutTrait
{
    use GeneralInventorable, CartItemInventorable, CompletePosCart, ItemCostTrait;
    // Todo: ilipat
    public function processCart($cart)
    {
        DB::transaction(function () use ($cart) {
            $newCart = new Cart();
            $newCart->user_id = $cart['user_id'];
            $newCart->salesman_id = $cart['user_id'];
            $newCart->customer_id = $cart['customer_id'] ?? null;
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

            $newCart->vat_amount = 0;
		    $newCart->vatable_sales = 0;

            if (env('VATABLE') == 1) {
                $newCart->vat_amount = $cart['sales']['vat_amount'];
                $newCart->vatable_sales = $cart['sales']['total_sales'] - $cart['sales']['vat_amount'];
            }
                    
            $newCart->state = CartState::DRAFT;
            $newCart->pos_state = PosState::VALIDATION;
            $newCart->module = CartModule::POS_APP;

            $newCart->save();

            $totalCostOfSales = 0;
            $totalItemDiscount = 0;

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
                    $this->getItemVariantCost($cartItem, $item['id'], $item['variant']['id']);
                }

                if (array_key_exists('modifier_items', $item)) {
                    foreach($item['modifier_items'] as $itemModifier) {
                        $modifierItem = ModifierItem::find($itemModifier['id']);

                        $this->getModifierItemCost($cartItem, $modifierItem);
                    }
                }

                // Get item cost
                $cost = $this->getCartItemCostOfSales($cartItem);
                $cartItem->cost_of_sales = $cost['cartItemCostOfSales'];
                $cartItem->cost = $cost['cartItemCost'];

                if (array_key_exists('variant', $item) || array_key_exists('modifier_items', $item)) {
                    $cartItem->cost_of_sales = $cost['cartItemCostOfSales'] * $cartItem->quantity;
                    $cartItem->cost = $cost['cartItemCostOfSales'];
                }

                $cartItem->gross_profit = ($cartItem->quantity  * $item['price_with_tax']) - $cartItem->cost_of_sales;

                $cartItem->save();

                $totalCostOfSales += $cartItem->cost_of_sales;
                $totalItemDiscount += $cartItem->discount;
            }

            $salesDiscount = 0;
            // foreach ($cart['sales']['discounts'] as $discount) {
            //     $salesDiscount += $discount['discount'];
            //     $newCart->discount = $salesDiscount;
            //     $newCart->sales_discount = $discount['sales_discount'] ?? 0;
            //     $newCart->is_sales_discount_percentage = $discount['is_percentage'] ?? 0;
            // }

            // Update cart
		    $newCart->discount = $cart['sales']['discount'] ?? 0;
            $newCart->cost_of_sales = $totalCostOfSales;
            $newCart->total_item_discount = $totalItemDiscount;
            $newCart->gross_profit = $newCart->total_sales - $totalCostOfSales;
            $newCart->save();

            // Complete cart transaction & generate receipts
            $this->completeCart($newCart);
        });
        dd('wtf');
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
