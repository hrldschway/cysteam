<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Events\CartItems\ItemAdjustment;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Models\Item;
use App\Models\ModifierItem;
use App\Models\Variant;

trait VariantItemAdjustmentTrait {
    use CartItemInventorable;

    protected function adjustCartItemQuantity(CartItem $cartItem, $returnQuantity = 0)
    {
        $cartItem->quantity -= $returnQuantity;
        $cartItem->save();
    }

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
    
    public function createVariantItemAdjustment($refundItem, CartItem $cartItem, Variant $variant) {
        $cart = $cartItem->cart;
        $this->adjustCartItemQuantity($cartItem, $refundItem['quantity']);
        $this->adjustCartItemVariantInventories($cartItem, $variant, $refundItem['quantity'], $refundItem['is_returned']);
        $result = event(new ItemAdjustment($cartItem, CartItemState::REFUND, $refundItem['quantity'], $refundItem['amount'], $refundItem['notes'], $refundItem['is_returned']));
        $this->recalculateSales($cartItem->cart);

        if ($refundItem['notes']) {
            $cartItem->comments()->create([
                'comment' => $refundItem['notes'],
                'user_id' => $refundItem['user_id'],
            ]);
        }

        $cart->refresh();
        $this->recalculateSales($cart);
        $cart->is_updated = true;
        $cart->save();
        return $result[0];
    }

    public function createModifierItemAdjustment($refundItem, CartItem $cartItem, ModifierItem $modifierItem) 
    {
        if($refundItem['is_returned']) { return $this->adjustModifierItem($cartItem, $modifierItem, $refundItem['quantity'], $refundItem['is_returned']); }
    }
}