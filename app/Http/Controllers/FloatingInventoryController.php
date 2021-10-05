<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\FloatingInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FloatingInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('floating_inventory.index');
    }

    public function cartItemCost(FloatingInventory $floatingInventory, CartItem $cartItem)
    {
        return view('floating_inventory.cart_item.update_item_cost', compact('floatingInventory', 'cartItem'));
    }

    public function cartItemCostStore(Request $request, FloatingInventory $floatingInventory, CartItem $cartItem)
    {
        Validator::make($request->all(), [
            'cost' => ['required', 'numeric']
        ])->validate();

        $cartItem->cost = $request->cost;
        $cartItem->cost_of_sales = $cartItem->quantity * $request->cost;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();

        return redirect()->route('floatingInventories.index')->withStatus('Item cost was updated!');
    }
}
