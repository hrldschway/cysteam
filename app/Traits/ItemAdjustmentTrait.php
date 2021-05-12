<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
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
            'adjustment_state' => ['bail', 'required', Rule::in(CartItemState::getValues())],
            'quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . $cartItem->quantity],
        ])->validate();

        if ($request->is_returned == 1) {
            $totalReturnItemQuantity = $request->quantity;
            $refundAmount = 0;
            $badOrderAmount = 0;

            foreach($inventories as $index => $inventory) {
                if($inventory->pivot->quantity >= $totalReturnItemQuantity) {
                    if ($request->adjustment_state != 'Bad Order') {
                        $inventory->quantity += $totalReturnItemQuantity;
                    }
                    
                    $refundAmount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);
                    $badOrderAmount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);

                    if($inventory->pivot->quantity - $totalReturnItemQuantity > 0) {
                        $pivotQuantity = $inventory->pivot->quantity - $totalReturnItemQuantity;
                        $cartItem->quantity = $pivotQuantity;
                        $cartItem->save();
                        $cartItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $pivotQuantity]);
                        
                        if($request->adjustment_state == 'Refund') {
                            $refund = new Refund();
                            $refund->cart_item_id = $cartItem->id;
                            $refund->quantity = $totalReturnItemQuantity;
                            $refund->amount = $refundAmount;
                            $refund->remarks = $request->description;
                            $refund->save();

                            $creditMemo = new CreditMemo();
                            $creditMemo->source_type = get_class($refund);
                            $creditMemo->source_id = $refund->id;
                            $creditMemo->customer_id = $cartItem->cart->customer_id;
                            $creditMemo->save();
                        }

                        if($request->adjustment_state == 'Bad Order') {
                            $badOrder = new BadOrder();
                            $badOrder->cart_item_id = $cartItem->id;
                            $badOrder->quantity = $totalReturnItemQuantity;
                            $badOrder->amount = $badOrderAmount;
                            $badOrder->remarks = $request->description;
                            $badOrder->save();

                            $creditMemo = new CreditMemo();
                            $creditMemo->source_type = get_class($badOrder);
                            $creditMemo->source_id = $badOrder->id;
                            $creditMemo->customer_id = $cartItem->cart->customer_id;
                            $creditMemo->save();
                        }
                    } else {
                        $cartItem->quantity = 0;
                        $cartItem->save();
                        $cartItem->inventories()->detach($inventory->id);

                        if($request->adjustment_state == 'Refund') {
                            $refund = new Refund();
                            $refund->cart_item_id = $cartItem->id;
                            $refund->quantity = $inventory->pivot->quantity;
                            $refund->amount = $refundAmount;
                            $refund->remarks = $request->description;
                            $refund->save();

                            $creditMemo = new CreditMemo();
                            $creditMemo->source_type = get_class($refund);
                            $creditMemo->source_id = $refund->id;
                            $creditMemo->customer_id = $cartItem->cart->customer_id;
                            $creditMemo->save();
                        }

                        if($request->adjustment_state == 'Bad Order') {
                            $badOrder = new BadOrder();
                            $badOrder->cart_item_id = $cartItem->id;
                            $badOrder->quantity = $totalReturnItemQuantity;
                            $badOrder->amount = $badOrderAmount;
                            $badOrder->remarks = $request->description;
                            $badOrder->save();

                            $creditMemo = new CreditMemo();
                            $creditMemo->source_type = get_class($badOrder);
                            $creditMemo->source_id = $badOrder->id;
                            $creditMemo->customer_id = $cartItem->cart->customer_id;
                            $creditMemo->save();
                        }
                    }

                    $inventory->save();

                    break;
                }

                if($totalReturnItemQuantity > $inventory->pivot->quantity) {
                    $totalReturnItemQuantity -= $inventory->pivot->quantity;
                    if($index === 0) {
                        if ($request->adjustment_state != 'Bad Order') {
                            $inventory->quantity += $inventory->pivot->quantity;
                        }
                        $cartItem->inventories()->detach($inventory->id);
                    } else {
                        if ($request->adjustment_state != 'Bad Order') {
                            $inventory->quantity += $totalReturnItemQuantity;
                        }
                        $cartItem->inventories()->detach($inventory->id);
                    }
                    $inventory->save();

                    $refundAmount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);
                    $badOrderAmount += (($totalReturnItemQuantity * $inventory->item->price) - $cartItem->discount);
                        
                    if($request->adjustment_state == 'Refund') {
                        $refund = new Refund();
                        $refund->cart_item_id = $cartItem->id;
                        $refund->quantity = $cartItem->quantity;
                        $refund->amount = $refundAmount;
                        $refund->remarks = $request->description;
                        $refund->save();

                        $creditMemo = new CreditMemo();
                        $creditMemo->source_type = get_class($refund);
                        $creditMemo->source_id = $refund->id;
                        $creditMemo->customer_id = $cartItem->cart->customer_id;
                        $creditMemo->save();
                    }

                    if($request->adjustment_state == 'Bad Order') {
                        $badOrder = new BadOrder();
                        $badOrder->cart_item_id = $cartItem->id;
                        $badOrder->quantity = $totalReturnItemQuantity;
                        $badOrder->amount = $badOrderAmount;
                        $badOrder->remarks = $request->description;
                        $badOrder->save();

                        $creditMemo = new CreditMemo();
                        $creditMemo->source_type = get_class($badOrder);
                        $creditMemo->source_id = $badOrder->id;
                        $creditMemo->customer_id = $cartItem->cart->customer_id;
                        $creditMemo->save();
                    }
                }
            }

            if($request->adjustment_state == CartItemState::REFUND()) {
                foreach($cartItem->refunds()->whereDoesntHave('generalInventory')->get() as $refund) {
                    $this->generateGeneralInventory($refund);
                }
            } else {
                if($request->adjustment_state != 'Bad Order') {
                    $this->generateGeneralInventory($cartItem, GeneralInventoryType::DEBIT(), $request->quantity);
                }
            }

            if($request->description) {
                $cartItem->comments()->create([
                    'comment' => $request->description,
                    'user_id' => $request->user()->id,
                ]);
            }
        } else {
            if($request->adjustment_state == 'Refund') {
                $refund = new Refund();
                $refund->cart_item_id = $cartItem->id;
                $refund->quantity = $request->quantity;
                $refund->amount = $request->amount;
                $refund->remarks = $request->description;
                $refund->save();

                $creditMemo = new CreditMemo();
                $creditMemo->source_type = get_class($refund);
                $creditMemo->source_id = $refund->id;
                $creditMemo->customer_id = $cartItem->cart->customer_id;
                $creditMemo->save();
            }

            if($request->adjustment_state == 'Bad Order') {
                $badOrder = new BadOrder();
                $badOrder->cart_item_id = $cartItem->id;
                $badOrder->quantity = $request->quantity;
                $badOrder->amount = $request->amount;
                $badOrder->remarks = $request->description;
                $badOrder->save();

                $creditMemo = new CreditMemo();
                $creditMemo->source_type = get_class($badOrder);
                $creditMemo->source_id = $badOrder->id;
                $creditMemo->customer_id = $cartItem->cart->customer_id;
                $creditMemo->save();
            }
        }
    }

}
