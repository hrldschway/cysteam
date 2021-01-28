<?php

namespace App\Http\Controllers;

use App\Enums\CartState;
use App\Http\Requests\SubInventoryRequest;
use App\Models\SubInventory;
use Illuminate\Http\Request;

class SubInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subInventories = SubInventory::all();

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
    public function show(SubInventory $subInventory)
    {
        $carts = $subInventory->customer->carts->where('state', CartState::COMPLETED);
        // dd($subInventory);

        // foreach ($carts as $cart) {
            // $cartItems = $cart->cartItems;
            // dd($cart->cartItems);
            // foreach($cart->cartItems as $cartItem) {
            //     dd($cartItem->item);
            // }
        // }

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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SubInventory $subInventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SubInventory  $subInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubInventory $subInventory)
    {
        //
    }
}
