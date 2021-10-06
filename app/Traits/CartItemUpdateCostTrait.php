<?php

namespace App\Traits;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

trait CartItemUpdateCostTrait
{
    public function updateItemCost(Request $request, CartItem $cartItem)
    {
        Validator::make($request->all(), [
            'cost' => ['required', 'numeric', 'min:0.1']
        ])->validate();

        $cartItem->cost = $request->cost;
        $cartItem->cost_of_sales = $cartItem->quantity * $request->cost;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();
    }
}