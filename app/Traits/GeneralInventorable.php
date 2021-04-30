<?php

namespace App\Traits;

use App\Enums\GeneralInventoryType;
use App\Models\Inventory;
use App\Models\CartItem;
use App\Models\GeneralInventory;
use App\Models\InventoryCountDiscrepancy;
use App\Models\PurchaseOrderItem;
use App\Models\Refund;
use Illuminate\Support\Str;

trait GeneralInventorable
{
    public function generateGeneralInventory($sourceModel, $type = GeneralInventoryType::DEBIT, $quantity = 'quantity')
    {
        $referenceNumber = strtoupper(Str::substr(class_basename($sourceModel), 0, 3)) . '-' 
            . str_pad($sourceModel->id, 10, '0', STR_PAD_LEFT);

        $generalInventory = new GeneralInventory();

        $selectedGeneralInventory = $sourceModel->generalInventories()
            ->whereNotNull(strtolower($type))->first();

        $selectedGeneralInventory && $generalInventory = $selectedGeneralInventory;

        $generalInventory->user_id = auth()->user()->id;

        if(get_class($sourceModel) == Refund::class) {
            $generalInventory->item_id = $sourceModel->cartItem->item->id;
        } else {
            $generalInventory->item_id = $sourceModel->item->id;
        }
        
        $generalInventory->source_type = get_class($sourceModel);
        $generalInventory->source_id = $sourceModel->id;
        $generalInventory->date = date('Y-m-d');
        $generalInventory->reference_number = $referenceNumber;
        
        if($type == GeneralInventoryType::DEBIT()) {
            if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $quantity)) {
                $generalInventory->debit = $quantity;
            } else {
                $generalInventory->debit = $sourceModel->{$quantity};
            }
        }
        
        if($type == GeneralInventoryType::CREDIT()) {
            if(preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $quantity)) {
                $generalInventory->credit = $quantity;
            } else {
                $generalInventory->credit = $sourceModel->{$quantity};
            }
        }

        $generalInventory->save();

        $inventoryCountDiscrepancy = InventoryCountDiscrepancy::where('item_id', $generalInventory->item_id)->first();

        if($inventoryCountDiscrepancy && $generalInventory->debit) {
            $inventoryCountDiscrepancy->quantity += $generalInventory->debit;
        } elseif($inventoryCountDiscrepancy && $generalInventory->credit) {
            $inventoryCountDiscrepancy->quantity -= $generalInventory->credit;
        }
        
        if(!$inventoryCountDiscrepancy) {
            $inventoryCountDiscrepancy = new InventoryCountDiscrepancy();
            $inventoryCountDiscrepancy->item_id = $generalInventory->item_id;

            if($generalInventory->debit) {
                $inventoryCountDiscrepancy->quantity = $generalInventory->debit;
            } else {
                $inventoryCountDiscrepancy->quantity = $generalInventory->credit;
            }

            $inventoryCountDiscrepancy->actual_inventory = 0;
            $inventoryCountDiscrepancy->date = $generalInventory->date;
        }

        $inventoryCountDiscrepancy->save();
    }
}