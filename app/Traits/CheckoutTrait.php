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

trait CheckoutTrait
{
    use GeneralInventorable, CartItemInventorable;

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
        $inventory->source_type = get_class($floatingInventory);
        $inventory->source_id = $floatingInventory->id;
        $inventory->purchase_price = 0;
        $inventory->quantity = $floatingInventory->quantity;
        $inventory->state = InventoryState::DRAFT;
        $inventory->save();
        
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
}