<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use AttributeAccessor;
use Throwable;
use Illuminate\Support\Facades\Log;

trait ComputeSaleTrait {
    // Todo: Ginagamit pa ba ito??
    public function computeSales(Request $request, Cart $cart) {
        try {
            DB::transaction(function () use ($request, $cart) {
                $vatableSales = 0;
                $vatAmount = 0;
                $costOfSales = 0;
                $grossProfit = 0;
                $grossAmount = 0;
                $totalCartDiscount = 0;
                $totalSales = 0;
                
                $pricing = $cart->customer->pricing;

                foreach ($cart->cartItems as $cartItem) {
                    $pricing && $pricingItem = $pricing->pricingItems()->where('item_id', $cartItem->item_id)->first();

                    if(isset($pricingItem) && $pricingItem) {
                        $cartItemDiscount = ((object_get($pricingItem, 'discount_rate', 0) / 100) * ($cartItem->price + ($cartItem->price * floatval(env('tax'))))) * $cartItem->quantity;
                    } else {
                        $cartItemDiscount = ((object_get($pricing, 'discount_rate', 0) / 100) * ($cartItem->price + ($cartItem->price * floatval(env('tax'))))) * $cartItem->quantity;
                    }

                    $itemSales = ($cartItem->price + ($cartItem->price * floatval(env('tax')))) * $cartItem->quantity;
                    $grossAmount += $itemSales;
                    $totalItemSales = $itemSales - $cartItemDiscount;
                    $totalSales += $totalItemSales;

                    $totalCartDiscount += $cartItemDiscount;
                    $cartItemCostOfSales = 0;
                    $totalItemCost = 0;
                    $totalItemInventoryCount = 0;
                    foreach ($cartItem->inventories as $inventory) {
                        $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);
                        $totalItemCost += $inventory->purchase_price;
                        $totalItemInventoryCount += $inventory->pivot->quantity;
                    }

                    $cartItemGrossProfit = $totalItemSales - $cartItemCostOfSales;
                    $costOfSales += $cartItemCostOfSales;
                    $grossProfit += $cartItemGrossProfit;

                    $cartItem->discount = $cartItemDiscount;
                    $cartItem->gross_profit = $cartItemGrossProfit;
                    $cartItem->cost_of_sales = $cartItemCostOfSales;
                    $cartItem->cost = AttributeAccessor::divnum($totalItemCost, $totalItemInventoryCount);
                    $cartItem->save();
                }

                $vatAmount = getVatAmount($totalSales);
                $vatableSales = $totalSales - $vatAmount;
                
                $totalSales += $cart->delivery_charge;
                
                $cart->payment_type = ($request->payment_type) ? $request->payment_type : $cart->payment_type;

                if (!empty($request->cash) && $cart->payment_type == CartPaymentType::CASH()) {
                    $cart->cash = $request->cash ?? 0;
                    $cart->change = ($request->cash - ($totalSales - $cart->discount)) ?? 0;
                }
                
                $cart->total_item_discount = $totalCartDiscount;
                $cart->is_paid = ($request->payment_type == CartPaymentType::CASH()) ? true : false;
                $cart->reference_number = $this->referenceNumber($cart->id);
                $cart->state = CartState::COMPLETED;
                $cart->vatable_sales = $vatableSales;
                $cart->vat_amount = $vatAmount;
                $cart->total_sales = $totalSales - $cart->discount;
                $cart->gross_profit = $grossProfit;
                $cart->gross_amount = $grossAmount;
                $cart->cost_of_sales = $costOfSales;
                $cart->customer_id = $cart->customer_id ?? 1; // Todo: make it nullable
                $cart->created_at = Carbon::now();
                $cart->save();
            });
        } catch (Throwable $e) {
            DB::rollback();
            // Todo: Log failed transaction
            Log::info($e);
        }
    }

}
