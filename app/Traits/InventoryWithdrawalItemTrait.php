<?php

namespace App\Traits;

use App\Enums\CostingMethod;
use App\Models\InventoryWithdrawal;
use Illuminate\Support\Facades\DB;

trait InventoryWithdrawalItemTrait
{
    public function withdrawItem($inventoryWithdrawal)
    {
        if (get_class($inventoryWithdrawal) === InventoryWithdrawal::class) {
            try {
                foreach ($inventoryWithdrawal->inventoryWithdrawalItems as $inventoryWithdrawalItem) {
                    if ($inventoryWithdrawalItem->item->costing_method == CostingMethod::FIFO) {
                        $inventories = $inventoryWithdrawalItem->item->inventories->sortBy('purchase_date');
                    } else {
                        $inventories = $inventoryWithdrawalItem->item->inventories->sortByDesc('purchase_date');
                    }
            
                    if ($inventoryWithdrawalItem->quantity > $inventories->sum('quantity')) {
                        return response()->json([
                            'type' => 'error',
                            'message' => $inventoryWithdrawalItem->item->name . ' only have remaining quantity of ' . $inventories->sum('quantity') . ' pc/s.'
                        ]);
                    }
            
                    if ($inventories->sum('quantity') <= 0) {
                        return response()->json([
                            'type' => 'error',
                            'message' => $inventoryWithdrawalItem->item->name . ' is currently out of stock.'
                        ]);
                    }
        
                    DB::beginTransaction();

                    $quantity = $inventoryWithdrawalItem->quantity;
                    
                    foreach ($inventories as $inventory) {
                        if ($inventory->quantity >= $quantity) {
                            $removeQuantity = $inventory->quantity - $quantity;
                            $quantity = 0;
                        } else {
                            $removeQuantity = 0;
                            $quantity = $quantity - $inventory->quantity;
                        }
            
                        $inventory->quantity = $removeQuantity;
                        $inventory->save();
            
                        if ($quantity === 0) {
                            continue;
                        }
                    }
                }

                DB::commit();

                $inventoryWithdrawal->is_submitted = 1;
                $inventoryWithdrawal->save();

                return response()->json([
                    'type' => 'status',
                    'message' => 'Inventory withdrawal item was submitted!'
                ]);
    
            } catch (\Throwable $th) {
                DB::rollBack();
    
                return response()->json([
                    'type' => 'error',
                    'message' => 'Failed to submit inventory withdrawal. Please check if the quantity the items are sufficient.'
                ]);
    
                throw $th;
            }
        }


        // try {
        //     $inventoryWithdrawalItem = new InventoryWithdrawalItem($request->validated());

        //     if ($inventoryWithdrawalItem->item->costing_method == CostingMethod::FIFO) {
        //         $inventories = $inventoryWithdrawalItem->item->inventories->sortBy('purchase_date');
        //     } else {
        //         $inventories = $inventoryWithdrawalItem->item->inventories->sortByDesc('purchase_date');
        //     }
    
        //     if ($inventoryWithdrawalItem->quantity > $inventories->sum('quantity')) {
        //         return response()->json([
        //             'type' => 'error',
        //             'message' => $inventoryWithdrawalItem->item->name . ' only have remaining quantity of ' . $inventories->sum('quantity') . ' pc/s.'
        //         ]);
        //     }
    
        //     if ($inventories->sum('quantity') <= 0) {
        //         return response()->json([
        //             'type' => 'error',
        //             'message' => $inventoryWithdrawalItem->item->name . ' is currently out of stock.'
        //         ]);
        //     }

        //     DB::beginTransaction();
                
        //         $inventoryWithdrawalItem->save();

        //         $quantity = $inventoryWithdrawalItem->quantity;
                
        //         foreach ($inventories as $inventory) {
        //             if ($inventory->quantity >= $quantity) {
        //                 $removeQuantity = $inventory->quantity - $quantity;
        //                 $quantity = 0;
        //             } else {
        //                 $removeQuantity = 0;
        //                 $quantity = $quantity - $inventory->quantity;
        //             }
        
        //             $inventory->quantity = $removeQuantity;
        //             $inventory->save();
        
        //             if ($quantity === 0) {
        //                 continue;
        //             }
        //         }

        //     DB::commit();
            
        //     return response()->json([
        //         'type' => 'status',
        //         'message' => 'Inventory withdrawal item was created!'
        //     ]);

        // } catch (\Throwable $th) {
        //     DB::rollBack();

        //     return response()->json([
        //         'type' => 'error',
        //         'message' => 'Failed to create inventory withdrawal item. Please check if the item quantity is sufficient.'
        //     ]);

        //     throw $th;
        // }
    }
}