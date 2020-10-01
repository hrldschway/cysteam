<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\User;
use App\Models\Waybill;
use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use App\Http\Requests\InventoryRequest;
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
        // Get all medicines.
        $medicines = Medicine::all('id', 'name');

        // Get all inventory states.
        $inventoryStates = array_values(InventoryState::asArray());

        // Get all trade types.
        $tradeTypes = array_values(TradeType::asArray());

        // Get all warehouses.
        $wareHouses = array_values(Warehouse::asArray());

        // Get all waybills.
        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory.create', compact('medicines', 'inventoryStates', 'tradeTypes', 'wareHouses', 'waybills'));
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

        $medicine = Medicine::find($request->validated()['medicine']);

        $inventory->user()->associate($request->user())->medicine()->associate($medicine)->save();

        $inventory->waybills()->attach($request->validated()['waybill']);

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
        $inventory->waybills;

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
        // Get all medicines.
        $medicines = Medicine::all('id', 'name');

        // Get all inventory states.
        $inventoryStates = array_values(InventoryState::asArray());

        // Get all trade types.
        $tradeTypes = array_values(TradeType::asArray());

        // Get all warehouses.
        $wareHouses = array_values(Warehouse::asArray());

        // Get all waybills.
        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory.edit', compact('inventory', 'medicines', 'inventoryStates', 'tradeTypes', 'wareHouses', 'waybills'));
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
        // Fill the inventory with the validated data.
        $inventory->fill($request->validated());

        // Find the medicine record with the validated medicine id.
        $medicine = Medicine::find($request->validated()['medicine']);

        // Associate the current user and medicine model then save to the database.
        $inventory->user()->associate($request->user())->medicine()->associate($medicine)->save();

        // Check if related waybill does not exists, if not attach the validated waybill id.
        if(!$inventory->waybills->where('id', $request->validated()['waybill'])->count()) {
            $inventory->waybills()->attach($request->validated()['waybill']);
        }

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

    /**
     * Show the form for attaching a waybill.
     *
     * @param Inventory $inventory
     * @return void
     */
    public function attachWaybillForm(Inventory $inventory)
    {
        // Get all waybills.
        $waybills = Waybill::all();

        return view('inventory.waybill', compact('inventory', 'waybills'));
    }

    /**
     * Attach the validated waybill to the database.
     *
     * @param Request $request
     * @param Inventory $inventory
     * @return void
     */
    public function attachWaybillStore(Request $request, Inventory $inventory)
    {
        $validatedData = $request->validate([
            'waybill' => ['bail', 'required', 'exists:waybills,id']
        ]);

        // Check if related waybill does not exists, if not attach the validated waybill id.
        if(!$inventory->waybills->where('id', $validatedData['waybill'])->count()) {
            $inventory->waybills()->attach($validatedData['waybill']);

            return redirect()->route('inventories.show', compact('inventory'))->withStatus('Waybill was attached!');
        }

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Waybill was already attached to the inventory!');
    }
}
