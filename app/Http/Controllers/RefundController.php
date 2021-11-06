<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\CartItem;
use App\Models\Item;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\VariantItemAdjustmentTrait;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    use ItemAdjustmentTrait;
    use VariantItemAdjustmentTrait;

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
                    if(!$nonVariantRefund->cartItemId) { return response()->json(['error' => 'The cart is not synchronized to server.']); }
                    $cartItem = CartItem::find($nonVariantRefund->cartItemId);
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
                    if(!$variantRefund->cartItemId) { return response()->json(['error' => 'The cart is not synchronized to server.']); }
                    $cartItem = CartItem::find($variantRefund->cartItemId);
                    $item = Item::find($variantRefund->item_id);
                    $refundItem = collect([
                        'state' => CartItemState::REFUND,
                        'is_returned' => true,
                        'quantity' => $variantRefund->quantity,
                        'notes' => $variantRefund->remarks,
                    ]);
                    return $this->createVariantItemAdjustment($refundItem, $item, $cartItem);
                }
                return response()->json(['message' => 'The refund was successful.']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
}
