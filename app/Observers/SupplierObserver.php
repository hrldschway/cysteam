<?php

namespace App\Observers;

use App\Models\ItemPreparation;
use App\Models\Payable;
use App\Models\Supplier;
use App\Traits\FirestoreTrait;
use App\Traits\ItemPreparationTrait;

class SupplierObserver
{
    use FirestoreTrait, ItemPreparationTrait;

    /**
     * Handle the Supplier "created" event.
     *
     * @param Supplier $supplier
     * @return void
     */
    public function created(Supplier $supplier)
    {
        $payable = new Payable();
        $payable->partner_type = get_class($supplier);
        $payable->partner_id = $supplier->id;
        $payable->balance = 0;
        $payable->last_payment = 0;
        $payable->last_payment_at = null;
        $payable->save();

        
        if (env('APP_ENABLED') == 1) {
            $this->updateSupplierInFirestore($supplier);
        }
    }

    /**
     * Handle the Supplier "updated" event.
     *
     * @param Supplier $supplier
     * @return void
     */
    public function updated(Supplier $supplier)
    {
        if (env('APP_ENABLED') == 1) {
            $this->updateSupplierInFirestore($supplier);

            $this->itemPreparation($supplier);
        }
    }

    /**
     * Handle the Supplier "deleted" event.
     *
     * @param Supplier $supplier
     * @return void
     */
    public function deleted(Supplier $supplier)
    {
        if (env('APP_ENABLED') == 1) {
            $this->deleteSupplierInFirestore($supplier);

            $this->itemPreparation($supplier);
        }
    }
}
