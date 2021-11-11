<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\ItemType;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\ModifierItem;
use App\Models\Variant;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\VariantItemAdjustmentTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            $result = 'No item to refund.';

            try {
                DB::beginTransaction();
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
                    $refundItem = collect([
                        'state' => CartItemState::REFUND,
                        'is_returned' => true,
                        'quantity' => $variantRefund->quantity,
                        'notes' => $variantRefund->remarks,
                        'amount' => $variantRefund->amount,
                        'user_id' => $variantRefund->user_id ?? 1
                    ]);

                    $variant = Variant::find($variantRefund->variant->id);
                    $result = $this->createVariantItemAdjustment($refundItem, $cartItem, $variant);

                    foreach($variantRefund->modifier_items as $modifierItem) {
                        $selectedModifierItem = ModifierItem::where('item_id', $modifierItem->item_id)
                            ->where('id', $modifierItem->id)->first();
                        $result = $this->createModifierItemAdjustment($refundItem, $cartItem, $selectedModifierItem);
                    }
                }

                if($result === true) {
                    return response()->json(['message' => 'The refund was successful.']);
                } else {
                    return response()->json(['error' => $result]);
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
}
