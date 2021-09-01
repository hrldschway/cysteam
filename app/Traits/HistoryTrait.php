<?php

namespace App\Traits;

use App\Models\History;
use App\Models\SupplierItemHistory;

trait HistoryTrait
{
    public function generateHistory($sourceModel)
    {
        $history = new History();
        $history->user_id = auth()->user()->id;
        $history->source_type = get_class($sourceModel);
        $history->source_id = $sourceModel->id;

        if (get_class($sourceModel) == 'App\Models\ReceiptEntryInventory') {
            $history->description = $sourceModel->item->name . ' was saved to draft list with the quantity of ' . $sourceModel->quantity . ' before saving to inventory.';
        } elseif (get_class($sourceModel) == 'App\Models\Inventory') {
            $history->description = $sourceModel->item->name . ' was saved to inventory with the quantity of ' . $sourceModel->quantity . '.';
        }

        $history->save();
    }

    public function generateSupplierItemHistory($supplierItem)
    {
        $supplierItemHistory = new SupplierItemHistory();
        $supplierItemHistory->supplier_item_id = $supplierItem->id;
        $supplierItemHistory->price = $supplierItem->price;
        $supplierItemHistory->save();
    }
}