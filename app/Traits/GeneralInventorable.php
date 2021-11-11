<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemAdjustmentType;
use App\Models\Inventory;
use App\Models\CartItem;
use App\Models\GeneralInventory;
use App\Models\InventoryCountDiscrepancy;
use App\Models\PurchaseOrderItem;
use App\Models\Refund;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

trait GeneralInventorable
{
    public function generateGeneralInventory($sourceModel, $type = GeneralInventoryType::DEBIT, $quantity = 'quantity', $itemId = null)
    {
        try {
            DB::beginTransaction();
            
            $itemAdjustmentTypes = ItemAdjustmentType::getValues();

            $referenceNumber = strtoupper(Str::substr(class_basename($sourceModel), 0, 3)) . '-' 
            . str_pad($sourceModel->id, 10, '0', STR_PAD_LEFT);

            $generalInventory = new GeneralInventory();

            $selectedGeneralInventory = $sourceModel->generalInventory()
                ->whereNotNull(strtolower($type))
                ->when($itemId, function($query) use($itemId) {
                    $query->where('item_id', $itemId);
                })->first();

            $selectedGeneralInventory && $generalInventory = $selectedGeneralInventory;

            $generalInventory->user_id = object_get(auth()->user(), 'id', 0);

            $generalInventory->item_id = object_get($sourceModel->item, 'id', null);
            if(in_array(get_class($sourceModel), $itemAdjustmentTypes) && !$itemId) {
                $generalInventory->item_id = $sourceModel->cartItem->item->id;
            } elseif($itemId) {
                $generalInventory->item_id = $itemId;
            }
            
            $generalInventory->source_type = get_class($sourceModel);
            $generalInventory->source_id = $sourceModel->id;
            $generalInventory->date = date('Y-m-d');
            $generalInventory->reference_number = $referenceNumber;
            
            if($type == GeneralInventoryType::DEBIT()) {
                if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $quantity)) {
                    $generalInventory->debit = $quantity;
                } else {
                    $generalInventory->debit = $sourceModel->{$quantity} ?? $quantity;
                }
            }
            
            if($type == GeneralInventoryType::CREDIT()) {
                if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $quantity)) {
                    $generalInventory->credit = $quantity;
                } else {
                    $generalInventory->credit = $sourceModel->{$quantity} ?? $quantity;
                }
            }
            $generalInventory->save();
            DB::commit();
            return true;
        } catch(\Throwable $th) {
            DB::rollBack();
            throw $th;
            if(request()->is('api/*')) { return $th; }
        }

    }
}