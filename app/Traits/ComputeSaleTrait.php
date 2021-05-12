<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\PaymentTerms;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\PricingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

trait ComputeSaleTrait {
    
    public function computeSales(Request $request, Cart $cart) {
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
                    $cartItemDiscount = ((object_get($pricingItem, 'discount_rate', 0) / 100) * round($cartItem->price * 1.12, 2)) * $cartItem->quantity;
                } else {
                    $cartItemDiscount = ((object_get($pricing, 'discount_rate', 0) / 100) * round($cartItem->price * 1.12, 2)) * $cartItem->quantity;
                }

                $itemSales = round($cartItem->price * 1.12, 2) * $cartItem->quantity;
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

                if ($request->is_returned) {
                    $cartItem->cost = $totalItemCost/$request->quantity;
                } else {
                    $cartItem->cost = $totalItemCost/$totalItemInventoryCount;
                }
                
                $cartItem->save();
            }

            $vatAmount = round(($totalSales/1.12) * 0.12, 2);
            $totalSales += $cart->delivery_charge;
            $vatableSales = $totalSales - $vatAmount;
            
            $cart->payment_type = ($request->payment_type) ? $request->payment_type : $cart->payment_type;

            if (!empty($request->cash) && $cart->payment_type == CartPaymentType::CASH()) {
                $cart->cash = $request->cash ?? 0;
                $cart->change = ($request->cash - ($totalSales - $cart->discount)) ?? 0;
            }
            
            $cart->total_item_discount = $totalCartDiscount;
            $cart->is_paid = ($request->payment_type == CartPaymentType::CASH()) ? true : false;
            $cart->reference_number = date('Y-m-d') . '-' . $cart->id;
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

            if ($request->payment_type == CartPaymentType::CREDIT()) {
                $collection = new Collection;
                $collection->customer_id = $cart->customer_id;
                $collection->collect_id = $cart->id;
                $collection->collect_type = get_class($cart);

                if ($cart->customer->payment_terms) {
                    if ($cart->customer->payment_terms == PaymentTerms::EOM) {

                        $cart->due_date_at = Carbon::now()->endOfMonth()->toDateString();
                        $collection->due_date_at = Carbon::now()->endOfMonth()->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_7) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_10) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
                    
                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_14) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_15) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_20) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_30) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_60) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();

                    } elseif ($cart->customer->payment_terms == PaymentTerms::NET_90) {

                        $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();
                        $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();

                    }
                    $cart->save();
                }
                $collection->save();
            }
        });
    }

}
