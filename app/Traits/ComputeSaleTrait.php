<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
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
            $grossSales = 0;
            $costOfSales = 0;
            $grossProfit = 0;
            $totalCartDiscount = 0;
            
            $pricing = $cart->customer->pricing;

            foreach ($cart->cartItems as $cartItem) {
                $pricing && $pricingItem = $pricing->pricingItems()->where('item_id', $cartItem->item_id)->first();

                if(isset($pricingItem) && $pricingItem) {
                    $cartItemDiscount = ((object_get($pricingItem, 'discount_rate', 0) / 100) 
                        * $cartItem->price) * $cartItem->quantity;
                } else {
                    $cartItemDiscount = ((object_get($pricing, 'discount_rate', 0) / 100) 
                        * $cartItem->price) * $cartItem->quantity;
                }

                $totalCartDiscount += $cartItemDiscount;
                $cartItemVatableSales = 0;
                $cartItemCostOfSales = 0;

                foreach ($cartItem->inventories as $inventory) {
                    $cartItemVatableSales += (($inventory->pivot->quantity * $inventory->item->price) 
                        - $cartItemDiscount);
                    $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);
                    $cartItem->cost = $inventory->purchase_price;
                }

                $cartItemGrossProfit = $cartItemVatableSales - $cartItemCostOfSales;

                $vatableSales += $cartItemVatableSales;
                $costOfSales += $cartItemCostOfSales;
                $grossProfit += $cartItemGrossProfit;

                $cartItem->discount = $cartItemDiscount;
                $cartItem->gross_profit = $cartItemGrossProfit;
                $cartItem->cost_of_sales = $cartItemCostOfSales;
                $cartItem->save();
            }

            $grossSales = $vatableSales + $cart->delivery_charge;
            $vatAmount = $vatableSales * 0.12;
            $grossSales = $vatableSales + $vatAmount + $cart->delivery_charge;
            $netAmount = $vatableSales - $totalCartDiscount ?? 0;
            
            $cart->payment_type = ($request->payment_type) ? $request->payment_type : $cart->payment_type;
            if (!empty($request->cash) && $cart->payment_type == CartPaymentType::CASH()) {
                $cart->cash = $request->cash ?? 0;
                $cart->change = ($request->cash - $grossSales) ?? 0;
            }
            
            $cart->discount = $totalCartDiscount;
            $cart->is_paid = ($request->payment_type == CartPaymentType::CASH()) ? true : false;
            $cart->reference_number = $this->referenceNumber($cart->id);
            $cart->state = CartState::COMPLETED;
            $cart->vatable_sales = $vatableSales;
            $cart->vat_amount = $vatAmount;
            $cart->total_sales = $grossSales;
            $cart->gross_profit = $grossProfit;
            $cart->cost_of_sales = $costOfSales;
            $cart->net_amount = $netAmount;
            $cart->customer_id = $cart->customer_id ?? 1; // Default id if no customer attached to cart
            $cart->created_at = Carbon::now();
            $cart->save();

            if ($request->payment_type == CartPaymentType::CREDIT()) {
                $collection = new Collection;
                $collection->create([
                    'customer_id' => $cart->customer_id,
                    'collect_id' => $cart->id,
                    'collect_type' => get_class($cart)
                ]);
            }
        });
    }

}
