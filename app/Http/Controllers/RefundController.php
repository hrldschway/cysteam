<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Models\CartItem;
use App\Traits\ItemAdjustmentTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class RefundController extends Controller
{
    use ItemAdjustmentTrait;

    public function refund(Request $request) {
        $refunds = json_decode($request->refunds);
        try {
            foreach($refunds as $refund) {
                $cartItem = CartItem::find($refund->cart_item_id);
                $cart = $cartItem->cart;

                $request->merge([
                    'state' => CartItemState::REFUND,
                    "is_returned" => false,
                    'adjust_pcs_quantity' => $refund->quantity,
                ]);

                $this->createCartItemAdjustment($request, $cart, $cartItem);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
        return response()->json(['message' => 'The refund was successful.']);
    }
}
