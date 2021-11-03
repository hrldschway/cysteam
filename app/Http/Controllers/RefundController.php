<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\CartItem;
use App\Traits\ItemAdjustmentTrait;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    use ItemAdjustmentTrait;

    public function refund(Request $request)
    {
        $refunds = json_decode($request->refunds);
        try {
            foreach ($refunds as $refund) {
                $cartItem = CartItem::find($refund->cart_item_id);
                $cart = $cartItem->cart;
                $itemAdjustmentRequest = new ItemAdjustmentRequest([
                    'state' => CartItemState::REFUND,
                    'is_returned' => false,
                    'adjust_pcs_quantity' => $refund->quantity,
                    'notes' => $refund->remarks,
                ]);
                $this->createCartItemAdjustment($itemAdjustmentRequest, $cart, $cartItem);
            }
            return response()->json(['message' => 'The refund was successful.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
