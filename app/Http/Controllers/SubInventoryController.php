<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Http\Requests\SubInventoryRequest;
use App\Models\Cart;
use App\Models\SubInventory;
use Illuminate\Http\Request;

class SubInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $subInventories = SubInventory::searchSubInventories($request->get('searchSubInventory'))->orderBy('name')->paginate(15);

        $subInventories->appends(['searchSubInventory' => $request->get('searchSubInventory')]);
        
        return view('sub_inventory.index', compact('subInventories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('sub_inventory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SubInventoryRequest $request)
    {
        $subInventory = new SubInventory($request->validated());

        $subInventory->save();

        if($request->from) {
            return redirect($request->from)->with(['active' => $subInventory->id, 'status' => 'Subinventory was added!']);
        }

        return redirect()->route('subInventories.index')->withStatus('Subinventory was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, SubInventory $subInventory)
    {
        $carts = $subInventory->customer->carts->where('state', CartState::COMPLETED)->paginate(15);

        return view('sub_inventory.show', compact('subInventory', 'carts'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(SubInventory $subInventory)
    {
        return view('sub_inventory.edit', compact('subInventory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function update(SubInventoryRequest $request, SubInventory $subInventory)
    {
        $subInventory->fill($request->validated())->save();

        return redirect()->route('subInventories.show', compact('subInventory'))->withStatus('Subinventory was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubInventory $subInventory)
    {
        $subInventory->delete();

        return redirect()->route('subInventories.index')->withStatus('Subinventory was deleted!');
    }

    public function cart(Request $request, $subInventory, Cart $cart)
    {
        $cartItems = $cart->cartItems($request->searchCartItem)->paginate(15);

        $cartItems->appends(['searchCartItem' => $request->searchCartItem]);

        return view('sub_inventory.cart', compact('cart', 'cartItems'));
    }
}
