<?php

namespace App\Traits;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Models\InventoryWithdrawal;
use Illuminate\Support\Facades\DB;
use App\Traits\GeneralInventorable;

trait InventoryWithdrawalItemTrait
{
    use GeneralInventorable;

    public function withdrawItem($inventoryWithdrawal)
    {
        if (get_class($inventoryWithdrawal) === InventoryWithdrawal::class) {
            try {
                $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems()->whereDoesntHave('generalInventory')->get();

                foreach ($inventoryWithdrawalItems as $inventoryWithdrawalItem) {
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
                    // Todo: Store source of inventory. Create new table: inventory_withrawal_item_inventories
					// Ticket: https://gitlab.com/cyrusjayson.dev/business-system/-/issues/983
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

                    $this->generateGeneralInventory($inventoryWithdrawalItem, GeneralInventoryType::CREDIT);
                    DB::commit();
                }

                $inventoryWithdrawal->is_submitted = 1;
                $inventoryWithdrawal->save();

                return response()->json([
                    'type' => 'status',
                    'message' => 'Inventory withdrawal item/s was submitted!'
                ]);
    
            } catch (\Throwable $th) {
                DB::rollBack();
    
                return response()->json([
                    'type' => 'error',
                    'message' => 'Failed to submit inventory withdrawal. Please check if the quantity of the items are sufficient.'
                ]);
    
                throw $th;
            }
        }
    }
}