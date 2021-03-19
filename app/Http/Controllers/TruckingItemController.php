<?php

namespace App\Http\Controllers;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Http\Requests\TruckingItemRequest;
use App\Models\Item;
use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\TruckingItemAdjustmentTrait;
use App\Traits\GeneralInventorable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TruckingItemController extends Controller
{
    use TruckingItemAdjustmentTrait, GeneralInventorable;
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Trucking $trucking)
    {
        $items = Item::whereHas('inventories', function ($query) {
                $query->where('quantity', '!=', 0);
        })->get();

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
        DB::transaction(function () use ($request) {
            $truckingItem = new TruckingItem($request->validated());
            $truckingItem->price = $truckingItem->item->price;
            $quantity = $truckingItem->quantity;
            
            $item = TruckingItem::where('trucking_id', $truckingItem->trucking_id)->where('item_id', $truckingItem->item_id)->first();

            if (!empty($item)) {
                $item->quantity += $truckingItem->quantity;
                $item->save();
                $truckingItem = $item;
            } else {
                $truckingItem->save();
            }

            if ($truckingItem->item->costing_method == CostingMethod::FIFO) {
                $inventories = $truckingItem->item->inventories->sortBy('purchase_date');
            } else {
                $inventories = $truckingItem->item->inventories->sortByDesc('purchase_date');
            }
            
            foreach ($inventories as $inventory) {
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

            $this->generateGeneralInventory($truckingItem, GeneralInventoryType::getValue('CREDIT'));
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
        $this->adjust($request, $truckingItem->inventories, $truckingItem);
        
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
