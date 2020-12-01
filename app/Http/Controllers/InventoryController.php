<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Medicine;
use App\Models\Shelve;
use App\Models\Waybill;
use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use App\Http\Requests\InventoryRequest;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    use AttachTrait;

    /**
     * Display the list of inventories.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Inventory::class);

        $inventories = Inventory::inventoriesGroupByMedicine($request->get('searchInventory'))->paginate(15);

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        return view('inventory.index', compact('inventories'));
    }

    /**
     * Display the related inventories of specified medicine.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Medicine $medicine
     * @return \Illuminate\Http\Response
     */
    public function medicine(Request $request, Medicine $medicine)
    {
        $this->authorize('viewAny', $medicine);

        $inventories = $medicine->inventories()->relatedInventoriesOfMedicine($request->get('searchInventory'))->paginate(15);

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        return view('inventory.medicine', compact('medicine', 'inventories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Inventory::class);

        $medicines = Medicine::all('id', 'name');

        $inventoryStates = array_values(InventoryState::asArray());

        $tradeTypes = array_values(TradeType::asArray());

        $wareHouses = array_values(Warehouse::asArray());

        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory.create', compact('medicines', 'inventoryStates', 'tradeTypes', 'wareHouses', 'waybills'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InventoryRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryRequest $request)
    {
        $this->authorize('create', Inventory::class);

        $inventory = new Inventory($request->validated());

        $inventory->user()->associate($request->user())->save();

        session()->forget('active');

        return redirect()->route('inventories.show', $inventory->id)->withStatus('Inventory was created!');
    }

    /**
     * Display the specified inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Inventory $inventory)
    {
        $this->authorize('view', $inventory);

        $waybills = $inventory->waybills;

        $shelves = $inventory->shelves($request->get('searchShelve'))->paginate(15);

        $shelves->appends(['searchShelve' => $request->get('searchShelve')]);

        $lots = $inventory->lots;

        return view('inventory.show', compact('inventory', 'waybills', 'shelves', 'lots'));
    }

    /**
     * Show the form for editing the specified inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit(Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $medicines = Medicine::all('id', 'name');

        $inventoryStates = array_values(InventoryState::asArray());

        $tradeTypes = array_values(TradeType::asArray());

        $wareHouses = array_values(Warehouse::asArray());

        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory.edit', compact('inventory', 'medicines', 'inventoryStates', 'tradeTypes', 'wareHouses', 'waybills'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\InventoryRequest $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $inventory->fill($request->validated());

        $inventory->user()->associate($request->user())->save();

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Inventory was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        $this->authorize('forceDelete', $inventory);

        $inventory->delete();

        return redirect()->route('inventories.index')->withStatus('Inventory was deleted!');
    }

    /**
     * Show the form for attaching a waybill.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachWaybillForm(Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $waybills = Waybill::select('id')->selectRaw("CONCAT(transaction_number, ' - ', consignee) as name")->get();

        if ($waybills->isEmpty()) return redirect()->route('waybills.create')->withStatus('Create a waybill first!');

        return view('inventory.waybill', compact('inventory', 'waybills'));
    }

    /**
     * Show the form for attaching shelve to inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachShelveForm(Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $shelves = Shelve::all('id', 'name');

        if ($shelves->isEmpty()) return redirect()->route('shelves.create')->withStatus('Create a shelve first!');

        return view('inventory.shelve', compact('inventory', 'shelves'));
    }

    /**
     * Attach the validated waybill to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachWaybillStore(Request $request, Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $this->attach($request, $inventory, 'waybill', 'single');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachWaybillForm'), compact('inventory'))->withStatus('Waybill was attached to the inventory!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function detachWaybill(Inventory $inventory, Waybill $waybill)
    {
        $this->authorize('update', $inventory);

        $this->detach($inventory, $waybill);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Waybill was detached to the inventory!');
    }

    /**
     * Attach the validated shelve to the database
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachShelveStore(Request $request, Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $this->attach($request, $inventory, 'shelve', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachShelveForm'), compact('inventory'))->withStatus('Shelve was attached to the inventory!');
    }

    /**
     * Detach the shelve to the inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function detachShelve(Inventory $inventory, Shelve $shelve)
    {
        $this->authorize('update', $inventory);

        $this->detach($inventory, $shelve);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Shelve was detached to the inventory!');
    }

    /**
     * Show the form for attaching the lot to inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachLotForm(Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $lots = Lot::all('id', 'lot_number as name');

        return view('inventory.lot', compact('inventory', 'lots'));
    }

    /**
     * Store the attached lot to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachLotStore(Request $request, Inventory $inventory)
    {
        $this->authorize('update', $inventory);

        $this->attach($request, $inventory, 'Lot', 'single');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachLotForm'), compact('inventory'))->withStatus('Lot was attached to the inventory!');
    }

    /**
     * Detach the lot to the inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @param  \App\Models\Lot $lot
     * @return \Illuminate\Http\Response
     */
    public function detachLot(Inventory $inventory, Lot $lot)
    {
        $this->authorize('update', $inventory);

        $this->detach($inventory, $lot);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Lot was detached to the inventory!');
    }

    /**
     * Get medicine inventories valuation.
     *
     * @return \Illuminate\Http\Response
     */
    public function valuation()
    {
        $this->authorize('viewAny', Inventory::class);

        $medicines = Medicine::whereHas('inventories')->get();

        $inventories = Inventory::all();

        return view('inventory.valuation', compact('medicines', 'inventories'));
    }

    /**
     * Get the specified medicine inventories valuation details.
     *
     * @param  \App\Models\Medicine $medicine
     * @return \Illuminate\Http\Response
     */
    public function valuationDetails(Medicine $medicine)
    {
        $this->authorize('view', $medicine);

        $medicine->inventories;

        return view('inventory.valuation_details', compact('medicine'));
    }
}
