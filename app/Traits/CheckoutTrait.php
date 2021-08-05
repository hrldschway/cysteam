<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Models\FloatingInventory;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;

trait CheckoutTrait
{
    use GeneralInventorable;

    public function checkInventory($cart, $cartItem, $quantity) 
    {
        if ($cartItem->item->item_type == ItemType::GOODS) {
            DB::transaction(function () use ($cart, $cartItem, $quantity) {
                $inventoryCount = $cartItem->item->inventories->count();

                if ($inventoryCount) {
                    $inventoryQuantity = $cartItem->item->inventories->sum('quantity');
                    if ($quantity > $inventoryQuantity) {
                        $itemQuantity = $quantity - $inventoryQuantity;
                    } else {
                        return;
                    }
                } else {
                    $itemQuantity = $quantity;
                }

                $floatingInventory = new FloatingInventory();
                $floatingInventory->cart_id = $cart->id;
                $floatingInventory->cart_item_id = $cartItem->id;
                $floatingInventory->quantity = $itemQuantity;
                $floatingInventory->save();

                $inventory = new Inventory();
                $inventory->item_id = $cartItem->item->id;
                $inventory->user_id = auth()->user()->id;
                $inventory->floating_inventory_id = $floatingInventory->id;
                $inventory->purchase_price = 0;
                $inventory->quantity = $floatingInventory->quantity;
                $inventory->state = InventoryState::DRAFT;
                $inventory->save();

                $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT, $inventory->quantity);
            });
        }
    }
}