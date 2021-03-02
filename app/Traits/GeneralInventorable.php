<?php

namespace App\Traits;

use App\Models\GeneralInventory;

trait GeneralInventorable
{
    public function generateGeneralInventory($sourceModel)
    {
        $generalInventory = new GeneralInventory();
        $generalInventory->user_id = auth()->user()->id;
        $generalInventory->item_id = $sourceModel->item->id;
        $generalInventory->source_type = class_basename($sourceModel);
        $generalInventory->source_id = $sourceModel->id;
        $generalInventory->date = date('Y-m-d');
        $generalInventory->transaction_code = ;
        $generalInventory->reference_number = ;

        if(class_basename($sourceModel) == 'Inventory') {
            $generalInventory->debit = $sourceModel->quantity;
        } else {
            $generalInventory->credit = $sourceModel->quantity;
        }
        $generalInventory->save();
    }
}