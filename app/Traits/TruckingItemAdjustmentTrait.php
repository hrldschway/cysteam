<?php

namespace App\Traits;

use App\Http\Requests\TruckingItemRequest;

trait TruckingItemAdjustmentTrait {

    /**
     * Adjust the quantity of related trucking item and inventories.
     *
     * @param  Illuminate\Http\TruckingItemRequest $request
     * @param  App\Models\Inventory $inventories
     * @param  integer $totalReturnItemQuantity
     * @param  App\Models\TruckingItem $truckingItem
     * @return void
     */
    public function adjust(TruckingItemRequest $request, $inventories, $truckingItem)
    {
        $totalReturnItemQuantity = $request->quantity;
        
        foreach($inventories as $index => $inventory) {
            if($inventory->pivot->quantity >= $totalReturnItemQuantity) {
                $inventory->quantity += $totalReturnItemQuantity;
                if($inventory->pivot->quantity - $totalReturnItemQuantity > 0) {
                    $pivotQuantity = $inventory->pivot->quantity - $totalReturnItemQuantity;
                    if($truckingItem->quantity > $inventory->pivot->quantity) {
                        $truckingItem->quantity = $truckingItem->quantity - $request->quantity;
                    } else {
                        $truckingItem->quantity = $pivotQuantity;
                    }
                    $truckingItem->save();
                    $truckingItem->inventories()->wherePivot('quantity', $inventory->pivot->quantity)->updateExistingPivot($inventory->id, ['quantity' => $pivotQuantity]);
                } else {
                    $truckingItem->quantity = 0;
                    $truckingItem->save();
                    $truckingItem->inventories()->detach($inventory->id);
                }
                $inventory->save();

                break;
            }

            if($totalReturnItemQuantity > $inventory->pivot->quantity) {
                $totalReturnItemQuantity -= $inventory->pivot->quantity;
                if($index === 0) {
                    $inventory->quantity += $inventory->pivot->quantity;
                    $truckingItem->inventories()->wherePivot('quantity', $inventory->pivot->quantity)->detach();
                } else {
                    $inventory->quantity += $totalReturnItemQuantity;
                    $truckingItem->inventories()->wherePivot('quantity', $inventory->pivot->quantity)->detach();
                }
                $inventory->save();
            }
        }
    }

}
