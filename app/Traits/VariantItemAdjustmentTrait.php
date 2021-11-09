<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Events\CartItems\ItemAdjustment;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Item;

trait VariantItemAdjustmentTrait {
    use CartItemInventorable;

    protected function adjustInventoryQuantity(Item $item, CartItem $cartItem, $returnQuantity = 0) {
        $floatingInventory = FloatingInventory::where('item_id', $item->id)
            ->where('cart_item_id', $cartItem->id)->first();
        
        if($floatingInventory) {
            $floatingInventory->quantity -= $returnQuantity;
            $floatingInventory->save();
        } elseif(!$floatingInventory && $cartItem->inventories) {
            $this->adjustCartItemInventories($cartItem, $returnQuantity, true);
        }
    }
    
    public function createVariantItemAdjustment($refundItem, Item $item, CartItem $cartItem) {
        if($refundItem['is_returned']) {
            $this->adjustInventoryQuantity($item, $cartItem, $refundItem['quantity']);
        }
        $result = event(new ItemAdjustment($cartItem, CartItemState::REFUND, $refundItem['quantity'], $refundItem['amount'], $refundItem['notes'], $refundItem['is_returned']));
        $this->recalculateSales($cartItem->cart);
        return $result[0];
    }
}