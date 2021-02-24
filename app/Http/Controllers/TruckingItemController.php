<?php

namespace App\Http\Controllers;

use App\Enums\CostingMethod;
use App\Http\Requests\TruckingItemRequest;
use App\Models\InventoryTruckingItem;
use App\Models\Item;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TruckingItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Trucking $trucking)
    {
        $items = Item::all('id', 'name');

        return view('trucking_item.create', compact('trucking', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TruckingItemRequest $request, Trucking $trucking)
    {
        $truckingItem = new TruckingItem($request->validated());
        $truckingItem->save();

        if ($truckingItem->item->costing_method == CostingMethod::FIFO) {
            $inventories = $truckingItem->item->inventories->sortBy('purchase_date');
        } else {
            $inventories = $truckingItem->item->inventories->sortByDesc('purchase_date');
        }

        $quantity = $truckingItem->quantity;


        DB::transaction(function () use ($truckingItem, $inventories, $quantity) {
            foreach ($inventories as $inventory) {
                $inventoryTruckingItem = new InventoryTruckingItem();
                $inventoryTruckingItem->trucking_item_id = $truckingItem->id;
                $inventoryTruckingItem->inventory_id = $inventory->id;
                $inventoryTruckingItem->quantity = $truckingItem->quantity;

                if ($inventory->quantity >= $quantity) {
                    $pivotQty = $quantity;
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
                    $pivotQty = $inventory->quantity;
                    $removeQuantity = 0;
                    $quantity = $quantity - $inventory->quantity;
                }

                if ($pivotQty > 0) {
                    $truckingItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                }
                
                $inventory->quantity = $removeQuantity;
                $inventory->save();

                if ($quantity === 0) {
                    continue;
                }
            }
        });

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking item was added!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TruckingItem  $truckingItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Trucking $trucking, TruckingItem $truckingItem)
    {
        $items = Item::all('id', 'name');

        return view('trucking_item.edit', compact('truckingItem', 'trucking', 'items'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TruckingItem  $truckingItem
     * @return \Illuminate\Http\Response
     */
    public function update(TruckingItemRequest $request, Trucking $trucking, TruckingItem $truckingItem)
    {
        $truckingItem->fill($request->validated())->save();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TruckingItem  $truckingItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(Trucking $trucking, TruckingItem $truckingItem)
    {
        $truckingItem->delete();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking item was deleted!'); 
    }
}
