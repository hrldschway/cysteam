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
                    $truckingItem->quantity = $pivotQuantity;
                    $truckingItem->save();
                    $truckingItem->inventories()->updateExistingPivot($inventory->id, ['quantity' => $pivotQuantity]);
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
                    $truckingItem->inventories()->detach($inventory->id);
                } else {
                    $inventory->quantity += $totalReturnItemQuantity;
                    $truckingItem->inventories()->detach($inventory->id);
                }
                $inventory->save();
            }
        }
    }

}
