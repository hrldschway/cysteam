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

    public function cartItemCost(FloatingInventory $floatingInventory)
    {
        return view('floating_inventory.cart_item.update_item_cost', compact('floatingInventory'));
    }

    public function cartItemCostStore(Request $request, FloatingInventory $floatingInventory)
    {
        Validator::make($request->all(), [
            'cost' => ['required', 'numeric', 'min:0.1']
        ])->validate();

        $cartItem = $floatingInventory->cartItem;
        $cartItem->cost = $request->cost;
        $cartItem->cost_of_sales = $cartItem->quantity * $request->cost;
        $cartItem->save();

        $cart = $cartItem->cart;
        $cart->cost_of_sales = $cart->cartItems->sum('cost_of_sales');
        $cart->save();

        $statusMessage = 'The cost of ' 
            . $cartItem->item->name . ($cartItem->item->brand 
                    ? ' (' . object_get($cartItem->item->brand, 'name', null) . ')' 
                    : null)
            . ' of cart ' . $cart->reference_number . ' was updated!';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('floatingInventories.index');
    }
}
