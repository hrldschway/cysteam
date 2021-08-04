<?php

namespace App\Traits;

use App\Enums\CartItemState;
use App\Enums\CostingMethod;
use App\Events\CartItems\ItemAdjustment;
use App\Http\Requests\ItemAdjustmentRequest;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CartItemSize;
use App\Models\Size;
use App\Models\Inventory;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ItemAdjustmentTrait
{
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

                $this->returnStocksToInventory($inventory, $totalReturnItemQuantity, $request->is_returned);

                $totalReturnItemQuantity = 0;
            }

            if ($totalReturnItemQuantity > $inventoryQuantity) {
                $totalReturnItemQuantity -= $inventoryQuantity;
                $cartItem->inventories()->detach($inventory->id);

                $this->returnStocksToInventory($inventory, $inventoryQuantity, $request->is_returned);
            }
            
            if (!$totalReturnItemQuantity) {
                $refundAmount = $this->getRefundAmount($cartItem, $removeInCartItemQuantity);
                event(new ItemAdjustment($cartItem, $request->state, $removeInCartItemQuantity, $refundAmount, $request->notes, $request->is_returned));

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

        $deductedTotal = ceil($quantity / $size->quantity);

        $remainingPivotTotal = $cartItemSize->total - $deductedTotal;

        $cartItem->sizes()->updateExistingPivot($size->id, ['total' => $remainingPivotTotal]);
        
        if ($remainingPivotTotal == 0) {
            $cartItem->sizes()->detach($size);
        }
    }

    private function returnStocksToInventory(Inventory $inventory, $returnQuantity, $isReturned = true)
    {
        if (!$isReturned) {
            return;
        }
        
        $inventory->quantity = $inventory->quantity + $returnQuantity;
        $inventory->save();
    }

    private function getRefundAmount(CartItem $cartItem, $returnQuantity)
    {
        $unitDiscount = $this->getCartItemUnitDiscount($cartItem);
        
        $unitPrice = $cartItem->price_with_tax - $unitDiscount;
        
        $itemRefundAmount = $unitPrice * $returnQuantity;

        $cartItemSalesDiscount = $this->getCartItemUnitSalesDiscount($cartItem);

        return $itemRefundAmount - $cartItemSalesDiscount;
    }

    private function getTotalCartGrossAmount(Cart $cart)
    {
        $totalCartGrossAmount = 0;

        foreach ($cart->cartItems as $cartItem) {
            $totalCartGrossAmount += $cartItem->unit_price_with_discount * $cartItem->quantity;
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

    private function getCartItemUnitSalesDiscount(CartItem $cartItem)
    {
        $cart = $cartItem->cart;

        if ($cart->is_sales_discount_percentage) {
            $unitSalesDiscount = $cartItem->unit_price_with_discount * ($cart->sales_discount / 100);
        } else {
            $unitSalesDiscount = $cart->discount / $cart->quantity;
        }

        return $unitSalesDiscount;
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
            $cartCostOfSales = 0;
            $cartGrossProfit = 0;

            foreach ($cart->cartItems as $cartItem) {
                $cartItemDetails = $this->processCartItem($cartItem);
                $cartGrossAmount   += $cartItemDetails['cartItemGrossAmount'];
                $cartItemsDiscount += $cartItemDetails['cartItemDiscount'];
                $cartCostOfSales   += $cartItemDetails['cartItemCostOfSales'];
                $cartGrossProfit   += $cartItemDetails['cartItemGrossProfit'];
            }

            $cartVatAmount = getVatAmount($cartGrossAmount - $cartItemsDiscount);
            $cartDiscount = $this->getCartSalesDiscount($cart);
            $cartTotalSales = ($cartGrossAmount - $cartItemsDiscount) - $cartDiscount;

            $cart->total_item_discount = $cartItemsDiscount;
            $cart->discount = $cartDiscount;
            $cart->gross_amount = $cartGrossAmount;
            $cart->vatable_sales = ($cartGrossAmount - $cartItemsDiscount) - $cartVatAmount;
            $cart->vat_amount = $cartVatAmount;
            $cart->total_sales = $cartTotalSales;
            $cart->change = $cart->cash - $cartTotalSales;
            $cart->gross_profit = $cartGrossProfit;
            $cart->cost_of_sales = $cartCostOfSales;
            $cart->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }
    }

    public function processCartItem(CartItem $cartItem)
    {
        if ($cartItem->quantity == 0) {
            $cartItem->gross_profit  = 0;
            $cartItem->cost_of_sales = 0;
            $cartItem->discount      = 0;
            $cartItem->cost          = 0;
            $cartItem->save();
        }

        $cartItemGrossAmount = $cartItem->price_with_tax * $cartItem->quantity;
        $cartItemDiscount = $this->getCartItemUnitDiscount($cartItem) * $cartItem->quantity;
        $cartItemSales = $cartItemGrossAmount - $cartItemDiscount;

        $itemCostDetails = $this->getCartItemCostDetails($cartItem);
        $cartItemCostOfSales = $itemCostDetails['cartItemCostOfSales'];
        $cartItemInventoryCount = $itemCostDetails['cartItemInventoryCount'];

        $cartItemGrossProfit = $cartItemSales - $cartItemCostOfSales;
        $cartItemCost = $cartItemCostOfSales / $cartItemInventoryCount;
        
        $cartItem->gross_profit  = $cartItemGrossProfit;
        $cartItem->cost_of_sales = $cartItemCostOfSales;
        $cartItem->discount      = $cartItemDiscount;
        $cartItem->cost          = $cartItemCost;
        $cartItem->save();

        return [
            'cartItemGrossAmount' => $cartItemGrossAmount,
            'cartItemDiscount'    => $cartItemDiscount,
            'cartItemSales'       => $cartItemSales,
            'cartItemCostOfSales' => $cartItemCostOfSales,
            'cartItemGrossProfit' => $cartItemGrossProfit,
        ];
    }

    public function getCartItemCostDetails(CartItem $cartItem)
    {
        $cartItemCostOfSales = 0;
        $cartItemInventoryCount = 0;
        if($cartItem->item->is_promo) {
            foreach($cartItem->item->promoItems as $promoItem) {
                $processItem = $this->processItem($cartItem, $promoItem);
                $cartItemCostOfSales += $processItem['cartItemCostOfSales'];
                $cartItemInventoryCount += $processItem['cartItemInventoryCount'];
            }
        } else {
            foreach ($cartItem->inventories as $inventory) {
                $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);
                $cartItemInventoryCount += $inventory->pivot->quantity;
            }    
        }
        return [
            'cartItemCostOfSales'    => $cartItemCostOfSales,
            'cartItemInventoryCount' => $cartItemInventoryCount,
        ];
    }

    public function processItem(CartItem $cartItem, Item $item)
    {
        $cartItemCostOfSales    = 0;
        $cartItemInventoryCount = 0;
        $totalQuantity = $cartItem->quantity * object_get($item, 'pivot.quantity', 0);
        $cartItemInventoryCount += $totalQuantity;
        switch ($item->costing_method) {
            case CostingMethod::FIFO:
                foreach($item->inventories->sortBy('purchase_date') as $inventory) {
                    $remainingQuantity = $totalQuantity - $inventory->quantity;

                    if ($totalQuantity >= $inventory->quantity) {
                        $occupiedQuantity = $totalQuantity - $remainingQuantity;
                        $cartItemCostOfSales += ($occupiedQuantity * $inventory->purchase_price);

                        if($remainingQuantity > 0) {
                            $cartItemCostOfSales += ($remainingQuantity * $inventory->purchase_price);
                        }
                        $remainingQuantity = 0;
                    } else {
                        $cartItemCostOfSales += ($totalQuantity * $inventory->purchase_price);
                        break;
                    }

                    if(!$remainingQuantity) {
                        break;
                    }
                }
                break;
            case CostingMethod::LIFO:
                foreach($item->inventories->sortByDesc('purchase_date') as $inventory) {
                    $cartItemCostOfSales += ($totalQuantity * $inventory->purchase_price);
                }
                break;
        }
        return [
            'cartItemCostOfSales' => $cartItemCostOfSales,
            'cartItemInventoryCount' => $cartItemInventoryCount,
        ];
    }

    public function createCartItemAdjustment(ItemAdjustmentRequest $request, Cart $cart, CartItem $cartItem)
    {
        $request->merge([
            'is_returned' => ($request->state == CartItemState::BAD_ORDER) ? $request->is_returned : true,
            'adjust_size_quantity' => convertNumberStringsToDecimal($request->adjust_size_quantity),
            'adjust_pcs_quantity' => getDecimalValue($request->adjust_pcs_quantity),
        ]);

        if ($request->sizes) {
            foreach ($request->sizes as $i => $size) {
                $quantity = $request->adjust_size_quantity[$i];
                $this->adjustCartItem($request, $cartItem, $quantity, $size);
            }
        }

        $this->adjustCartItem($request, $cartItem, $request->adjust_pcs_quantity);

        if ($request->notes) {
            $cartItem->comments()->create([
                'comment' => $request->notes,
                'user_id' => $request->user()->id,
            ]);
        }

        $cart->refresh();

        $this->recalculateSales($cart);

        $cart->is_updated = true;
        $cart->save();
    }
}
