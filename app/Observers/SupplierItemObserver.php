<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\SupplierItem;

class SupplierItemObserver
{
    /**
     * Handle the SupplierItem "created" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function created(SupplierItem $supplierItem)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $supplierItem->id;
            $itemPreparation->source_type = get_class($supplierItem);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the SupplierItem "updated" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function updated(SupplierItem $supplierItem)
    {
        if (env('APP_ENABLED') == 1) {
            $itemPreparation = new ItemPreparation();
            $itemPreparation->source_id = $supplierItem->id;
            $itemPreparation->source_type = get_class($supplierItem);
            $itemPreparation->is_done = false;
            $itemPreparation->save();
        }
    }

    /**
     * Handle the SupplierItem "deleted" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function deleted(SupplierItem $supplierItem)
    {
        //
    }

    /**
     * Handle the SupplierItem "restored" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function restored(SupplierItem $supplierItem)
    {
        //
    }

    /**
     * Handle the SupplierItem "force deleted" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function forceDeleted(SupplierItem $supplierItem)
    {
        //
    }
}
