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
        if(!$request->refunds) {
            return response()->json(['error' => 'Please pass the cart items to refund.']);
        } else {
            $refunds = collect(json_decode($request->refunds));
            $nonVariantRefunds = $refunds->whereNull('variant')->all();
            $variantRefunds = $refunds->whereNotNull('variant')->all();
            
            try {
                foreach($nonVariantRefunds as $nonVariantRefund) {
                    if(!$nonVariantRefund->cart_item_id) { return response()->json(['error' => 'The cart is not synchronized to server.']); }
                    $cartItem = CartItem::find($nonVariantRefund->cart_item_id);
                    $cart = $cartItem->cart;
                    $itemAdjustmentRequest = new ItemAdjustmentRequest([
                        'state' => CartItemState::REFUND,
                        'is_returned' => false,
                        'adjust_pcs_quantity' => $nonVariantRefund->quantity,
                        'notes' => $nonVariantRefund->remarks,
                    ]);
                    $this->createCartItemAdjustment($itemAdjustmentRequest, $cart, $cartItem);
                }

                foreach($variantRefunds as $variantRefund) {
                    if(!$variantRefund->cart_item_id) { return response()->json(['error' => 'The cart is not synchronized to server.']); }
                    $cartItem = CartItem::find($variantRefund->cart_item_id);
                    $cart = $cartItem->cart;
                }
                return response()->json(['message' => 'The refund was successful.']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
}
