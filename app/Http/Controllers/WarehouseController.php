<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $warehouses = Warehouse::searchWarehouses($request->get('searchWarehouse'))->paginate(15);

        $warehouses->appends(['searchWarehouse' => $request->get('searchWarehouse')]);

        return view('warehouse.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('warehouse.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WarehouseRequest $request)
    {
        $warehouse = new Warehouse($request->validated());

        $warehouse->save();

        if($request->from) {
            $appendedRequest = '';
            if($request->itemId) {
                $appendedRequest .=  '&itemId=' . $request->itemId;
            }
            return redirect($request->from . '?warehouseId='. $warehouse->id . $appendedRequest)
                ->with(['status' => 'Warehouse was added!']);
        };

        return redirect()->route('warehouses.index')->withStatus('Warehouse was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function show(Warehouse $warehouse, Request $request)
    {
        $inventories = $warehouse->inventories()->paginate(15);

        // $inventories = Inventory::latest()->searchWarehouseInventories($request->get('searchWarehouseInventories'))->paginate(15);

        // $inventories->appends(['searchWarehouseInventories' => $request->get('searchWarehouseInventories')]);

        return view('warehouse.show', compact('warehouse', 'inventories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function edit(Warehouse $warehouse)
    {
        return view('warehouse.edit', compact('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function update(WarehouseRequest $request, Warehouse $warehouse)
    {
        $warehouse->fill($request->validated())->save();

        return redirect()->route('warehouses.show', compact('warehouse'))->withStatus('Warehouse was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Warehouse  $warehouse
     * @return \Illuminate\Http\Response
     */
    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();

        return redirect()->route('warehouses.index')->withStatus('Warehouse was deleted!');
    }
}
