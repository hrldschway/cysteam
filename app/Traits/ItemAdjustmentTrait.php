<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Models\Refund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

trait ItemAdjustmentTrait {

    /**
     * Adjust the quantity of related cart item and inventories.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Models\Inventory $inventories
     * @param  integer $totalReturnItemQuantity
     * @param  App\Models\CartItem $cartItem
     * @return void
     */
    public function adjust(Request $request, $inventories, $cartItem)
    {
        Validator::make($request->all(), [
            'state' => ['bail', 'required', Rule::in(CartItemState::getValues())],
            'adjust_quantity' => ['bail', 'required', 'numeric', 'lte:' . $cartItem->quantity],
        ])->validate();

        $totalReturnItemQuantity = $request->adjust_quantity;

        foreach($inventories as $index => $inventory) {
            $refundAmount = 0;
            if($inventory->pivot->quantity >= $totalReturnItemQuantity) {
                $inventory->quantity += $totalReturnItemQuantity;

                if($inventory->pivot->quantity - $totalReturnItemQuantity > 0) {
                    $pivotQuantity = $inventory->pivot->quantity - $totalReturnItemQuantity;
                    $cartItem->quantity = $pivotQuantity;
                    $cartItem->save();
                    $cartItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $pivotQuantity]);

                    $refundAmount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);
                    
                    if($request->state == 'Refund') {
                        $refund = new Refund();
                        $refund->cart_items_id = $cartItem->id;
                        $refund->quantity = $cartItem->quantity;
                        $refund->amount = $refundAmount;
                        $refund->save();
                    }
                } else {
                    $cartItem->quantity = 0;
                    $cartItem->save();
                    $cartItem->inventories()->detach($inventory->id);
                }
                $inventory->save();
                break;
            }

            if($totalReturnItemQuantity > $inventory->pivot->quantity) {
                $totalReturnItemQuantity -= $inventory->pivot->quantity;
                if($index === 0) {
                    $inventory->quantity += $inventory->pivot->quantity;
                    $cartItem->inventories()->detach($inventory->id);
                } else {
                    $inventory->quantity += $totalReturnItemQuantity;
                    $cartItem->inventories()->detach($inventory->id);
                }
                $inventory->save();
            }
        }

        if($request->notes) {
            $cartItem->comments()->create([
                'comment' => $request->notes,
                'user_id' => $request->user()->id,
            ]);
        }
    }

}
