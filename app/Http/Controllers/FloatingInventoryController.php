<?php

namespace App\Http\Controllers;

use App\Models\FloatingInventory;
use App\Traits\CartItemUpdateCostTrait;
use Illuminate\Http\Request;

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

        if ($floatingInventory->is_item_ingredient) {
            $this->updateItemIngredientCost($request, $cartItem, $floatingInventory->item);
            
            $message = $floatingInventory->item->name_with_brand . ' for ' . $cartItem->item->name_with_brand;
        } elseif ($floatingInventory->is_modifier_item) {
            $this->updateModifierItemCost($request, $cartItem, $floatingInventory->item);

            $message = $floatingInventory->item->name_with_brand . ' for ' . $cartItem->item->name_with_brand . ' add ons';
        } else {
            $this->updateItemCost($request->cost, $cartItem);
            $message = $cartItem->item->name_with_brand;
        }

        $statusMessage = 'The cost of ' . $message
            . ' of cart ' . $cartItem->cart->reference_number . ' was updated!';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('floatingInventories.index');
    }
}
