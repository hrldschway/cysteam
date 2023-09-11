<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Inventory;
use App\Models\Item;

trait FloatingInventoryTrait
{
    use GeneralInventorable;

    public function createFloatingInventory(CartItem $cartItem, Item $item, $floatingInventoryQuantity, $isItemIngredient = false, $isModifierItem = false)
    {
        $floatingInventoryQuantity = abs($floatingInventoryQuantity); // convert negative to positive
        // Todo: Why firstOrNew?
        $floatingInventory = FloatingInventory::firstOrNew([
            'cart_id' => $cartItem->cart_id,
            'cart_item_id' => $cartItem->id,
            'item_id' => $item->id,
            'quantity' => $floatingInventoryQuantity,
        ]);
        $floatingInventory->cart_id = $cartItem->cart_id;
        $floatingInventory->cart_item_id = $cartItem->id;
        $floatingInventory->item_id = $item->id;
        $floatingInventory->quantity = $floatingInventoryQuantity;
        $floatingInventory->is_item_ingredient = $isItemIngredient;
        $floatingInventory->is_modifier_item = $isModifierItem;
        $floatingInventory->save();

        $this->createInventory($item, $floatingInventory, $cartItem);
    }

    public function createInventory(Item $item, FloatingInventory $floatingInventory, CartItem $cartItem)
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

        $this->generateGeneralInventory($floatingInventory, GeneralInventoryType::DEBIT(), $inventory->quantity, $item->id);
    }
}
