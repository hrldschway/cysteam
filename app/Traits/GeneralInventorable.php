<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemAdjustmentType;
use App\Models\Inventory;
use App\Models\InventoryCountDiscrepancy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

trait GeneralInventorable
{
    public function generateGeneralInventory(
        Model $sourceModel,
        GeneralInventoryType $type,
        $quantity = 'quantity',
        ?int $itemId = null
    ) {
        try {
            DB::beginTransaction();
            $referenceNumber = Str::upper(Str::substr(class_basename($sourceModel), 0, 3))
                . '-'  . Str::padLeft($sourceModel->id, 10, '0');

            $beforeStocksOnHand = (float) Inventory::selectRaw('SUM(quantity) AS total_quantity')
                ->where('item_id', object_get($sourceModel, 'item_id', $itemId))
                ->pluck('total_quantity')
                ->first();

            $generalInventory = $sourceModel->generalInventory()
                ->whereNotNull(Str::lower(GeneralInventoryType::CREDIT()))
                ->when($itemId, function ($query) use ($itemId) {
                    $query->where('item_id', $itemId);
                })->firstOrNew();
            $generalInventory->user_id = object_get(auth()->user(), 'id', 0);
            $generalInventory->item_id = object_get($sourceModel, 'item_id');
            if (in_array(get_class($sourceModel), $itemAdjustmentTypes = ItemAdjustmentType::getValues()) && !$itemId) {
                $generalInventory->item_id = $sourceModel->cartItem->item_id;
            } elseif ($itemId) {
                $generalInventory->item_id = $itemId;
            }
            $generalInventory->source_type = get_class($sourceModel);
            $generalInventory->source_id = $sourceModel->id;
            $generalInventory->date = date('Y-m-d');
            $generalInventory->reference_number = $referenceNumber;

            switch ($type) {
                case GeneralInventoryType::DEBIT:
                    $generalInventory->debit = $sourceModel->{$quantity} ?? $quantity;
                    if (is_numeric($quantity)) {
                        $generalInventory->debit = $quantity;
                        $generalInventory->stock_on_hand = $beforeStocksOnHand + $quantity;
                        if ($generalInventory->source_type === InventoryCountDiscrepancy::class) {
                            $generalInventory->stock_on_hand = $beforeStocksOnHand + object_get($generalInventory->source, 'discrepancy', 0);
                        }
                    }
                    break;
                case GeneralInventoryType::CREDIT:
                    $generalInventory->credit = $sourceModel->{$quantity} ?? $quantity;
                    if (is_numeric($quantity)) {
                        $generalInventory->credit = $quantity;
                        $generalInventory->stock_on_hand = $beforeStocksOnHand - $quantity;
                        if ($generalInventory->source_type === InventoryCountDiscrepancy::class) {
                            $generalInventory->stock_on_hand = $beforeStocksOnHand - abs(object_get($generalInventory->source, 'discrepancy', 0));
                        }
                    }
                    break;
            }
            $generalInventory->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
