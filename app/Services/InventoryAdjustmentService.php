<?php

namespace App\Services;

use App\Enums\GeneralInventoryType;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Arr;

class InventoryAdjustmentService
{
    use GeneralInventorable;

    public function saveInventoryAdjustment(array $attributes)
    {
        $inventoryAdjustment = new InventoryAdjustment([
            'item_id' => Arr::get($attributes, 'item_id'),
            'date' => Arr::get($attributes, 'date'),
            'adjustment_type' => Arr::get($attributes, 'adjustment_type'),
            'transaction_type' => Arr::get($attributes, 'transaction_type'),
            'quantity' => Arr::get($attributes, 'quantity', 0),
            'reason' => Arr::get($attributes, 'reason'),
            'is_subtracted' => Arr::get($attributes, 'is_subtracted', false),
            'user_id' => Arr::get($attributes, 'user_id')
        ]);
        $inventoryAdjustment->save();

        if ($inventoryAdjustment->is_subtracted === true) {
            $this->generateGeneralInventory($inventoryAdjustment, GeneralInventoryType::CREDIT());

            $inventories = Inventory::where('item_id', $inventoryAdjustment->item_id)
                ->oldest()->get();

            $quantity = $inventoryAdjustment->quantity;

            foreach ($inventories as $inventory) {
                if ($quantity > $inventory->quantity) {
                    $quantity -= $inventory->quantity;
                    $inventory->quantity = 0;
                } else {
                    $inventory->quantity -= $quantity;
                    $quantity = 0;
                }

                $inventory->save();

                if ($quantity === 0) {
                    continue;
                }
            }
        }
    }
}
