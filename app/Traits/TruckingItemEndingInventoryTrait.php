<?php

namespace App\Traits;

trait TruckingItemEndingInventoryTrait {

    /**
     * Return items from trucking item ending inventory to inventory
     * 
     * @param App\Models\Inventory $inventories
     * @param integer $totalReturnItemQuantity
     * @return void
     */

    public function return($endingQuantity, $inventories)
    {
        $totalReturnItemQuantity = $endingQuantity;
        
        foreach($inventories as $index => $inventory) {
            if($inventory->pivot->quantity >= $totalReturnItemQuantity) {
                $inventory->quantity += $totalReturnItemQuantity;
                $inventory->save();

                break;
            }

            if($totalReturnItemQuantity > $inventory->pivot->quantity) {
                $totalReturnItemQuantity -= $inventory->pivot->quantity;
                if($index === 0) {
                    $inventory->quantity += $inventory->pivot->quantity;
                } else {
                    $inventory->quantity += $totalReturnItemQuantity;
                }
                $inventory->save();
            }
        }
    }
}