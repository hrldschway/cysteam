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
use Throwable;

trait ItemAdjustmentTrait
{
    use GeneralInventorable;

    public function adjustCartItem(Request $request, CartItem $cartItem, Float $totalReturnItemQuantity = 0, Int $sizeId = null)
    {
        if ($totalReturnItemQuantity == 0) {
            return;
        }
        
        if ($sizeId) {
            $this->updateSizeAndGetQuantity($sizeId, $totalReturnItemQuantity, $cartItem);
        }

        $inventories = $cartItem->inventories;
        $removeInCartItemQuantity = $totalReturnItemQuantity;
        foreach ($inventories as $inventory) {
            $inventoryQuantity = floatval($inventory->pivot->quantity);
            if ($inventoryQuantity >= $totalReturnItemQuantity) {
                $remainingQuantity = $inventoryQuantity - $totalReturnItemQuantity;

                if ($remainingQuantity > 0) {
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
                } else {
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

        foreach ($cart->cartItems as $cartItem) {
            $totalCartQuantity += $cartItem->quantity + $cartItem->refunds->sum('quantity');
        }

        return (float) $totalCartQuantity;
    }

    private function getTotalCartGrossAmount(Cart $cart)
    {
        $totalCartGrossAmount = 0;

        foreach ($cart->cartItems as $cartItem) {
            $unitDiscount = $this->getCartItemUnitDiscount($cartItem);

            $totalCartGrossAmount += ($cartItem->price_with_tax - $unitDiscount)
                * ($cartItem->quantity + $cartItem->refunds->sum('quantity'));
        }

        return (float) $totalCartGrossAmount;
    }

    private function getCartItemUnitDiscount(CartItem $cartItem)
    {
        if ($cartItem->is_item_discount_percentage) {
            $unitDiscount = $cartItem->price_with_tax * ($cartItem->item_discount / 100);
        } else {
            $unitDiscount = $cartItem->item_discount;
        }

        return (float) $unitDiscount;
    }

    private function getCartSalesDiscount(Cart $cart)
    {
        $totalCartGrossAmount = $this->getTotalCartGrossAmount($cart);

        if ($cart->is_sales_discount_percentage) {
            $salesDiscount = $totalCartGrossAmount * ($cart->sales_discount / 100);
        } else {
            $salesDiscount = $cart->sales_discount;
        }

        return (float) $salesDiscount;
    }

    public function recalculateSales(Cart $cart)
    {
        try {
            DB::beginTransaction();
                $cartGrossAmount = 0;
                $cartItemsDiscount = 0;
                $cartSales = 0;
                $cartCostOfSales = 0;
                $cartGrossProfit = 0;

                foreach($cart->cartItems as $cartItem) {
                    $cartItemGrossAmount = $cartItem->price_with_tax * $cartItem->quantity;
                    $cartGrossAmount += $cartItemGrossAmount;
                    $cartItemDiscount = $this->getCartItemUnitDiscount($cartItem) * $cartItem->quantity;
                    $cartItemsDiscount += $cartItemDiscount;
                    $cartItemSales = $cartItemGrossAmount - $cartItemDiscount;
                    $cartSales += $cartItemSales;
                    $cartItemCosts = $this->calculateCartItemCost($cartItem, $cartItemSales);
                    $cartGrossProfit += $cartItemCosts['cartItemGrossProfit'];
                    $cartCostOfSales += $cartItemCosts['cartItemCostOfSales'];
                    $cartItem->discount = $cartItemDiscount;
                    $cartItem->cost     = $cartItemCost;
                    $cartItem->save();
                }

                $cartVatAmount = getVatAmount($cartGrossAmount - $cartItemsDiscount);
                $cartGrossAmount = $this->getTotalCartGrossAmount($cart);
                $cartDiscount = $this->getCartSalesDiscount($cart);

                $cart->total_item_discount = $cartItemsDiscount;
                $cart->discount = $cartDiscount;
                $cart->gross_amount = $cartGrossAmount;
                $cart->vatable_sales = ($cartGrossAmount - $cartItemsDiscount) - $cartVatAmount;
                $cart->vat_amount = $cartVatAmount;
                $cart->total_sales = ($cartGrossAmount - $cartItemsDiscount) - $cartDiscount;
                $cart->gross_profit = $cartGrossProfit;
                $cart->cost_of_sales = $cartCostOfSales;
                $cart->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            Log::info($th);
        }
    }

    private function calculateCartItemCost(CartItem $cartItem, $cartItemSales)
    {
        $cartItemCostOfSales = 0;
        $cartItemInventoryCount = 0;

        foreach($cartItem->inventories as $inventory) {
            $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);
            $cartItemInventoryCount += $inventory->pivot->quantity;
        }

        $cartItemGrossProfit = $cartItemSales - $cartItemCostOfSales;
        $cartItemCost = $cartItemCostOfSales / $cartItemInventoryCount;
        
        $cartItem->gross_profit  = $cartItemGrossProfit;
        $cartItem->cost_of_sales = $cartItemCostOfSales;
        $cartItem->save();

        return [
            'cartItemGrossProfit' => $cartItemGrossProfit,
            'cartItemCostOfSales' => $cartItemCostOfSales,
        ];
    }
}
