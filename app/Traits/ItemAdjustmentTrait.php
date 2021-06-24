<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Enums\GeneralInventoryType;
use App\Events\CartItems\ItemAdjustment;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CartItemInventory;
use App\Models\CartItemSize;
use App\Models\Size;
use App\Models\Inventory;
use App\Traits\GeneralInventorable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use phpDocumentor\Reflection\Types\Float_;

trait ItemAdjustmentTrait {

    use GeneralInventorable;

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
    }

    public function adjustCartItem(Request $request, CartItem $cartItem, Float $totalReturnItemQuantity = 0, Int $sizeId = null)
    {
        if ($totalReturnItemQuantity == 0 ) {
            return;
        }
        
        if ($sizeId) {
            $this->updateSizeAndGetQuantity($sizeId, $totalReturnItemQuantity, $cartItem);
        }

        $inventories = $cartItem->inventories;
		$removeInCartItemQuantity = $totalReturnItemQuantity;
        foreach($inventories as $inventory) {
			$inventoryQuantity = floatval($inventory->pivot->quantity);
            if ($inventoryQuantity >= $totalReturnItemQuantity) {
				$remainingQuantity = $inventoryQuantity - $totalReturnItemQuantity;

				if($remainingQuantity > 0) {
					$cartItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $remainingQuantity]);
                } else {
					$cartItem->inventories()->detach($inventory->id);
                }
                
				$this->returnStocksToInventory($inventory, $totalReturnItemQuantity);

				$totalReturnItemQuantity = 0;
            }

			if ($totalReturnItemQuantity > $inventoryQuantity) {
                $totalReturnItemQuantity -= $inventoryQuantity;
				$cartItem->inventories()->detach($inventory->id);
				$this->returnStocksToInventory($inventory, $inventoryQuantity);
			}
			
			if (!$totalReturnItemQuantity) {
                $refundAmount = $this->getRefundAmount($cartItem, $removeInCartItemQuantity);
                event(new ItemAdjustment($cartItem, $request->state, $removeInCartItemQuantity, $refundAmount, $request->notes));

				$cartItem->quantity = $cartItem->quantity - $removeInCartItemQuantity;
				$cartItem->save();

                $cartItem->refresh();
				break;
			}
        }
    }

	private function updateSizeAndGetQuantity($sizeId, $quantity, $cartItem)
	{
		$cartItemSize = cartItemSize::find($sizeId);
		$size = Size::find($cartItemSize->size_id);

		for ($x = 1; $x <= $cartItemSize->total; $x++) {
			if ($quantity == 0) {
				break;
			}

			if ($size->quantity >= $quantity) {
				$pivotTotal = $cartItemSize->total - 1;
				if ($pivotTotal) {
					$cartItem->sizes()->updateExistingPivot($size->id, ['total' => $pivotTotal]);
				}else{
					$cartItem->sizes()->detach($size);
				}
				
				$quantity = 0;
			} else {
				$quantity = $quantity - $size->quantity;
				$cartItem->sizes()->detach($size);
			}
		}
	}

	private function returnStocksToInventory(Inventory $inventory, $returnQuantity)
	{
        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT, $returnQuantity);
        $inventory->quantity = $inventory->quantity + $returnQuantity;
		$inventory->save();
	}

	private function getRefundAmount(CartItem $cartItem, $returnQuantity)
	{
        $cart = $cartItem->cart;

        $totalQuantity = $cartItem->quantity + $cartItem->refunds->sum('quantity');

        $unitDiscount = $this->getCartItemUnitDiscount($cartItem);

        $unitPrice = $cartItem->price_with_tax - $unitDiscount;

        $itemRefundAmount = round($unitPrice * $returnQuantity, 2);

        $totalCartQuantity = $this->getTotalCartQuantity($cart) + $returnQuantity;

        $salesDiscount = $this->getCartSalesDiscount($cart);
        
        $unitSalesDiscount = $salesDiscount / $totalCartQuantity;

        $salesRefundAmount = round($unitSalesDiscount * $returnQuantity, 2);

        return $itemRefundAmount - $salesRefundAmount;
	}

    private function getTotalCartQuantity(Cart $cart)
    {
        $totalCartQuantity = 0;

        foreach($cart->cartItems as $cartItem) {
            $totalCartQuantity += $cartItem->quantity + $cartItem->refunds->sum('quantity');
        }

        return (float) $totalCartQuantity;
    }

    private function getTotalCartGrossAmount(Cart $cart)
    {
        $totalCartGrossAmount = 0;

        foreach($cart->cartItems as $cartItem) {
            if($cartItem->is_item_discount_percentage) {
                $unitDiscount = $cartItem->price_with_tax * ($cartItem->item_discount / 100);
            } else {
                $unitDiscount = $cartItem->item_discount;
            }

            $totalCartGrossAmount += ($cartItem->price_with_tax - $unitDiscount) 
                * ($cartItem->quantity + $cartItem->refunds->sum('quantity'));
        }

        return (float) $totalCartGrossAmount;
    }

    private function getCartItemUnitDiscount(CartItem $cartItem)
    {
        if($cartItem->is_item_discount_percentage) {
            $unitDiscount = $cartItem->price_with_tax * ($cartItem->item_discount / 100);
        } else {
            $unitDiscount = $cartItem->item_discount;
        }

        return (float) $unitDiscount;
    }

    private function getCartSalesDiscount(Cart $cart)
    {
        $totalCartGrossAmount = $this->getTotalCartGrossAmount($cart);

        if($cart->is_sales_discount_percentage) {
            $salesDiscount = $totalCartGrossAmount * ($cart->sales_discount / 100);
        } else {
            $salesDiscount = $cart->sales_discount;
        }

        return (float) $salesDiscount;
    }
}
