<?php

namespace App\Traits;

use App\Models\CartItem;
use App\Models\CartItemItemIngredient;
use App\Models\CartItemModifierItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

trait CartItemUpdateCostTrait
{
    public function updateItemCost($cost = 0, CartItem $cartItem)
    {
        $cartItem->cost = $cost;
        $cartItem->cost_of_sales = $cartItem->quantity * $cost;
        $cartItem->gross_profit = bcsub(
            bcmul($cartItem->price, $cartItem->quantity, 2),
            $cartItem->cost_of_sales,
            2
        );
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems()
            ->selectRaw('SUM(cost_of_sales) AS total_cost')
            ->pluck('total_cost')->first();
        $cart->gross_profit = $cart->cartItems()
            ->selectRaw('SUM(gross_profit) AS total_gross_profit')
            ->pluck('total_gross_profit')->first();
        $cart->save();
    }

    public function updateItemIngredientCost(Request $request, CartItem $cartItem, Item $item)
    {
        $this->validateCost($request);

        DB::transaction(function () use ($request, $cartItem, $item) {
            $cartItemItemIngredient = CartItemItemIngredient::where('cart_item_id', $cartItem->id)
                ->whereHas('itemIngredient', function ($query) use ($item) {
                    $query->where('ingredient_id', $item->id);
                })->first();

            $cartItemItemIngredient->cost = $request->cost;
            $cartItemItemIngredient->save();

            $this->updateCartCostOfSales($cartItem);
        });
    }

    public function updateModifierItemCost(Request $request, CartItem $cartItem, Item $item)
    {
        $this->validateCost($request);

        DB::transaction(function () use ($request, $cartItem, $item) {
            $cartItemModifierItem = CartItemModifierItem::where('cart_item_id', $cartItem->id)
                ->whereHas('modifierItem', function ($query) use ($item) {
                    $query->where('item_id', $item->id);
                })->first();

            $cartItemModifierItem->cost = $request->cost;
            $cartItemModifierItem->save();

            $this->updateCartCostOfSales($cartItem);
        });
    }

    private function validateCost($request)
    {
        Validator::make($request->all(), [
            'cost' => ['required', 'numeric', 'min:0.1']
        ])->validate();
    }

    private function updateCartCostOfSales(CartItem $cartItem)
    {
        $cartItemCostOfSales = 0;

        foreach ($cartItem->cartItemItemIngredients as $cartItemItemIngredient) {
            $cartItemCostOfSales += $cartItemItemIngredient->cost;
        }

        foreach ($cartItem->cartItemModifierItems as $cartItemModifierItem) {
            $cartItemCostOfSales += $cartItemModifierItem->cost;
        }

        $cartItem->cost_of_sales = $cartItemCostOfSales * $cartItem->quantity;
        $cartItem->cost = $cartItemCostOfSales;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();
    }
}
