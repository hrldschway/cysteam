<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\FloatingInventory;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FloatingInventoryController extends Controller
{
    use CartItemUpdateCostTrait;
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
        $cartItem = $floatingInventory->cartItem;
        
        return view('cart_item.update_item_cost', compact('floatingInventory', 'cartItem'));
    }

    public function cartItemCostStore(Request $request, FloatingInventory $floatingInventory)
    {
        $cartItem = $floatingInventory->cartItem;

        $this->updateItemCost($request, $cartItem);

        $statusMessage = 'The cost of '
            . $cartItem->item->name . ($cartItem->item->brand
                    ? ' (' . object_get($cartItem->item->brand, 'name', null) . ')'
                    : null)
            . ' of cart ' . $cartItem->cart->reference_number . ' was updated!';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('floatingInventories.index');
    }
}
