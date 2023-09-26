<?php

namespace App\Services;

use App\Enums\GeneralInventoryType;
use App\Models\Inventory;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    use GeneralInventorable;

    public function saveInventory(array $attributes)
    {
        try {
            DB::beginTransaction();
            $inventory = Inventory::firstOrNew([
                'id' => Arr::get($attributes, 'id')
            ]);
            $inventory->fill([
                'item_id' => Arr::get($attributes, 'item_id'),
                'purchase_price' => Arr::get($attributes, 'purchase_price', 0),
                'quantity' => Arr::get($attributes, 'quantity', 0),
                'warehouse_id' => Arr::get($attributes, 'warehouse_id'),
                'purchase_date' => Arr::get($attributes, 'purchase_date')
                    ? Carbon::parse(Arr::get($attributes, 'purchase_date'))->format('Y-m-d') : null,
                'lot_number' => Arr::get($attributes, 'lot_number'),
                'expiration_at' => Arr::get($attributes, 'expiration_at')
                    ? Carbon::parse(Arr::get($attributes, 'expiration_at'))->format('Y-m-d') : null,
                'user_id' => Arr::get($attributes, 'user_id'),
                'purchase_order_item_id' => Arr::get($attributes, 'purchase_order_item_id')
            ]);
            $inventory->save();
            $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());
            DB::commit();
            return $inventory;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
