<?php

namespace App\Traits;

use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Item;

trait VariantItemAdjustmentTrait {
    
    
    protected function adjustInventoryQuantity(Item $item, CartItem $cartItem, $returnQuantity = 0) {
        $floatingInventory = FloatingInventory::where('item_id', $item->id)
            ->where('cart_item_id', $cartItem->id)->first();

        if($floatingInventory) {
            $floatingInventory->quantity -= $returnQuantity;
            $floatingInventory->save();
        } else {
            $inventories = $cartItem->inventories()->where('inventories.item_id', $item->id)->get();
            $totalReturnQuantity = $returnQuantity;
            foreach($inventories as $inventory) {
                $pivotQty = $inventory->pivot->quantity;
                if($totalReturnQuantity > $pivotQty) {
                    $totalReturnQuantity -= $pivotQty;
                    $inventory->quantity += $pivotQty;
                    $inventory->save();
                } else {
                    $inventory->quantity += $totalReturnQuantity;
                    $inventory->save();
                    continue;
                }
            }
        }

        return response()->json(['yow' => 'Floating inventory', 'error' => $floatingInventory]);
    }
    
    public function createVariantItemAdjustment($refundItem, Item $item, CartItem $cartItem) {
        if($refundItem['is_returned']) {
            return $this->adjustInventoryQuantity($item, $cartItem);
        }
        return response()->json(['error' => $refundItem]);
    }

}