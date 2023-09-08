<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Models\Inventory;
use App\Models\InventoryCountDiscrepancy;
use App\Models\InventoryExpense;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

trait InventoryCountDiscrepancyTrait
{
    use GeneralInventorable;

    public function adjustInventoryQuantities(Item $item, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        try {
            DB::transaction(function () use ($item, $inventoryCountDiscrepancy) {
                $selectedItemInventoryQuantity = $inventoryCountDiscrepancy->quantity;
                $actualInventoryQuantity = $inventoryCountDiscrepancy->actual_inventory;


                if ($selectedItemInventoryQuantity > $actualInventoryQuantity) {
                    $totalDiscrepancyQuantity = ($selectedItemInventoryQuantity - $actualInventoryQuantity);

                    $inventories = $item->inventories()->where('quantity', '>', 0)
                        ->orderBy('created_at')->get();

                    $discrepancyQuantity = $totalDiscrepancyQuantity;
                    foreach ($inventories as $inventory) {
                        if ($inventory->quantity >= $discrepancyQuantity) {
                            $removeQuantity = $inventory->quantity - $discrepancyQuantity;
                            $currentDiscrepancyQuantity = $discrepancyQuantity;
                            $discrepancyQuantity = 0;
                        } else {
                            $removeQuantity = 0;
                            $discrepancyQuantity -= $inventory->quantity;
                            $currentDiscrepancyQuantity = $inventory->quantity;
                        }

                        $inventory->quantity = $removeQuantity;
                        $inventory->save();

                        // Add to inventory expense for recording.
                        $inventoryExpense = new InventoryExpense();
                        $inventoryExpense->inventory_id = $inventory->id;
                        $inventoryExpense->inventory_count_discrepancy_id = $inventoryCountDiscrepancy->id;
                        $inventoryExpense->total_amount = $currentDiscrepancyQuantity * $inventory->purchase_price;
                        $inventoryExpense->save();

                        if ($discrepancyQuantity === 0) {
                            continue;
                        }
                    }

                    $this->generateGeneralInventory(
                        $inventoryCountDiscrepancy,
                        GeneralInventoryType::CREDIT(),
                        $totalDiscrepancyQuantity
                    );
                } elseif ($actualInventoryQuantity > $selectedItemInventoryQuantity) {
                    $discrepancyQuantity = ($actualInventoryQuantity - $selectedItemInventoryQuantity);
                    $latestInventory = $item->inventories()->latest()->where('purchase_price', '>', 0)->first();

                    $inventory = new Inventory();
                    $inventory->item_id = $item->id;
                    $inventory->user_id = auth()->user()->id;
                    // Todo: To get to supplier item price later on.
                    $inventory->purchase_price = $latestInventory->purchase_price ?? 0;

                    if ($item->inventories->isNotEmpty()) {
                        $existingInventory = $item->inventories()->where('purchase_price', '!=', 0)
                            ->where('quantity', '>', 0)
                            ->orderByDesc('id')->latest()->get()->first();

                        if ($existingInventory) {
                            $inventory->purchase_price = $existingInventory->purchase_price;
                        }
                    }

                    $inventory->quantity = $discrepancyQuantity;
                    $inventory->source_type = get_class($inventoryCountDiscrepancy);
                    $inventory->source_id = $inventoryCountDiscrepancy->id;
                    $inventory->save();

                    $this->generateGeneralInventory(
                        $inventoryCountDiscrepancy,
                        GeneralInventoryType::DEBIT(),
                        $discrepancyQuantity
                    );
                }
            });
        } catch (\Throwable $th) {
            throw ($th);
            return $th;
        }
    }
}
