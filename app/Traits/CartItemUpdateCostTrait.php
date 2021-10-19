<?php

namespace App\Traits;

use App\Models\CartItem;
use App\Models\CartItemItemIngredient;
use App\Models\CartItemModifierItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

trait CartItemUpdateCostTrait
{
    public function updateItemCost(Request $request, CartItem $cartItem)
    {
        $this->validateCost($request);

        $cartItem->cost = $request->cost;
        $cartItem->cost_of_sales = $cartItem->quantity * $request->cost;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();
    }

    public function updateItemIngredientCost(Request $request, CartItem $cartItem, Item $item)
    {
        $this->validateCost($request);

        $cartItemItemIngredient = CartItemItemIngredient::where('cart_item_id', $cartItem->id)
            ->whereHas('itemIngredient', function ($query) use ($item) {
                $query->where('ingredient_id', $item->id);
            })->first();

        $cartItemItemIngredient->cost = $request->cost;
        $cartItemItemIngredient->save();

        $this->updateCartCostOfSales($cartItem, $cartItemItemIngredient->cost);
    }

    public function updateModifierItemCost(Request $request, CartItem $cartItem, Item $item)
    {
        $this->validateCost($request);

        $cartItemModifierItem = CartItemModifierItem::where('cart_item_id', $cartItem->id)
            ->whereHas('modifierItem', function ($query) use ($item) {
                $query->where('item_id', $item->id);
            })->first();
        
        $cartItemModifierItem->cost = $request->cost;
        $cartItemModifierItem->save();

        $this->updateCartCostOfSales($cartItem, $cartItemModifierItem->cost);
    }

    private function validateCost($request)
    {
        Validator::make($request->all(), [
            'cost' => ['required', 'numeric', 'min:0.1']
        ])->validate();
    }

    private function updateCartCostOfSales(CartItem $cartItem, $cost = 0)
    {
        $cartItemTotalInventoryCount = 0;
        $cartItemCostOfSales = 0;
        
        foreach ($cartItem->inventories as $inventory) {
            $cartItemCostOfSales += ($inventory->pivot->quantity * $inventory->purchase_price);

            if ($inventory->purchase_price == 0) {
                $cartItemCostOfSales += $cost;
            }

            $cartItemTotalInventoryCount += $inventory->pivot->quantity;
        }

        $cartItem->cost_of_sales = $cartItemCostOfSales * $cartItem->quantity;
        $cartItem->cost = $cartItemCostOfSales;
        $cartItem->save();
        
        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();
    }
}
