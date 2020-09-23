<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use App\Http\Requests\InventoryRequest;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inventories = Inventory::with('medicine')->get();

        return view('inventory.index', compact('inventories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $medicines = Medicine::all('id', 'name');
        $inventoryStates = array_values(InventoryState::asArray());
        $tradeTypes = array_values(TradeType::asArray());
        $wareHouses = array_values(Warehouse::asArray());

        return view('inventory.create', compact('medicines', 'inventoryStates', 'tradeTypes', 'wareHouses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryRequest $request)
    {
        $inventory = new Inventory($request->validated());
        $medicine = Medicine::find($request->validated()['medicine_id']);

        $inventory->user()->associate($request->user())->medicine()->associate($medicine)->save();

        return redirect()->route('inventories.index')->withStatus('Inventory was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit(Inventory $inventory)
    {
        $medicines = Medicine::all('id', 'name');
        $inventoryStates = array_values(InventoryState::asArray());
        $tradeTypes = array_values(TradeType::asArray());
        $wareHouses = array_values(Warehouse::asArray());

        return view('inventory.edit', compact('inventory', 'medicines', 'inventoryStates', 'tradeTypes', 'wareHouses'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $inventory->fill($request->validated())->save();

        return redirect()->route('inventories.index')->withStatus('Inventory was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventories.index')->withStatus('Inventory was deleted!');
    }
}
