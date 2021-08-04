<?php

namespace App\Traits;

use App\Enums\InventoryState;
use App\Models\FloatingInventory;
use App\Models\Inventory;

trait CheckoutTrait
{
    public function checkInventory($cart, $cartItem, $quantity) 
    {
        $inventoryCount = $cartItem->item->inventories->count();
        dump('Inventory count: ' . $inventoryCount);

        if ($inventoryCount) {
            $inventoryQuantity = $cartItem->item->inventories->sum('quantity');

            if ($quantity > $inventoryQuantity) {
                $itemQuantity = $quantity - $inventoryQuantity;
            }
        } else {
            $itemQuantity = $quantity;
        }

        dump('Item quantity: ' . $itemQuantity);

        $this->generateFloatingInventory($cart, $cartItem, $itemQuantity);
    }

    public function generateFloatingInventory($cart, $cartItem, $itemQuantity)
    {
        $floatingInventory = new FloatingInventory();
        $floatingInventory->cart_id = $cart->id;
        $floatingInventory->cart_item_id = $cartItem->id;
        $floatingInventory->quantity = $itemQuantity;
        $floatingInventory->save();

        dump($floatingInventory);
        
        $this->generateInventory($cartItem, $floatingInventory);
    }

    public function generateInventory($cartItem, $floatingInventory)
    {
        $inventory = new Inventory();
        $inventory->item_id = $cartItem->item->id;
        $inventory->user_id = auth()->user()->id;
        $inventory->floating_inventory_id = $floatingInventory->id;
        $inventory->purchase_price = 0;
        $inventory->quantity = $floatingInventory->quantity;
        $inventory->state = InventoryState::DRAFT;
        $inventory->save();

        dump($inventory);
    }
}