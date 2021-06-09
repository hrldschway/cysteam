<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
use App\Events\CartItems\ItemAdjustment;
use App\Models\BadOrder;
use App\Models\CreditMemo;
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
            'adjust_quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . $cartItem->quantity],
        ])->validate();

        $totalReturnItemQuantity = $request->adjust_quantity;
        $amount = 0;

        foreach($inventories as $index => $inventory) {
            if($inventory->pivot->quantity >= $totalReturnItemQuantity) {
                if ($request->state != CartItemState::BAD_ORDER) {
                    $inventory->quantity += $totalReturnItemQuantity;
                }
                
                $amount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);

                if($inventory->pivot->quantity - $totalReturnItemQuantity > 0) {
                    $pivotQuantity = $inventory->pivot->quantity - $totalReturnItemQuantity;
                    $cartItem->quantity = $pivotQuantity;
                    $cartItem->save();
                    $cartItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $pivotQuantity]);
                    
                    event(new ItemAdjustment($cartItem, $request->state, $totalReturnItemQuantity, $amount, $request->notes));
                } else {
                    $cartItem->quantity = 0;
                    $cartItem->save();
                    $cartItem->inventories()->detach($inventory->id);

                    event(new ItemAdjustment($cartItem, $request->state, $inventory->pivot->quantity, $amount, $request->notes));
                }

                $inventory->save();

                break;
            }

            if($totalReturnItemQuantity > $inventory->pivot->quantity) {
                $totalReturnItemQuantity -= $inventory->pivot->quantity;
                if($index === 0) {
                    if ($request->state != CartItemState::BAD_ORDER) {
                        $inventory->quantity += $inventory->pivot->quantity;
                    }
                    $cartItem->inventories()->detach($inventory->id);
                } else {
                    if ($request->state != CartItemState::BAD_ORDER) {
                        $inventory->quantity += $totalReturnItemQuantity;
                    }
                    $cartItem->inventories()->detach($inventory->id);
                }
                $inventory->save();

                $amount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);
                
                if($request->state == CartItemState::REFUND) {
                    event(new ItemAdjustment($cartItem, $request->state, $cartItem->quantity, $amount, $request->notes));
                } else if($request->state == CartItemState::BAD_ORDER) {
                    event(new ItemAdjustment($cartItem, $request->state, $totalReturnItemQuantity, $amount, $request->notes));
                }
            }
        }

        if($request->state == CartItemState::REFUND) {
            foreach($cartItem->refunds()->whereDoesntHave('generalInventory')->get() as $refund) {
                $this->generateGeneralInventory($refund);
            }
        } else {
            if($request->state != CartItemState::BAD_ORDER) {
                $this->generateGeneralInventory($cartItem, GeneralInventoryType::DEBIT(), $request->adjust_quantity);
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
