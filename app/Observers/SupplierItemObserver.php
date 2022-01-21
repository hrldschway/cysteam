<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\SupplierItem;
use App\Traits\ItemPreparationTrait;

class SupplierItemObserver
{
    use ItemPreparationTrait;

    /**
     * Handle the SupplierItem "created" event.
     *
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return void
     */
    public function created(SupplierItem $supplierItem)
    {
        if (env('APP_ENABLED') == 1) {
            $this->itemPreparation($supplierItem);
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
            $this->itemPreparation($supplierItem);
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
        if (env('APP_ENABLED') == 1) {
            $this->itemPreparation($supplierItem);
        }
    }
}
