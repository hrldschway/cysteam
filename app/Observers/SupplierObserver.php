<?php

namespace App\Observers;

use App\Models\Payable;
use App\Models\Supplier;

class SupplierObserver
{
    public function created(Supplier $supplier)
    {
        $payable = new Payable();
        $payable->partner_type = get_class($supplier);
        $payable->partner_id = $supplier->id;
        $payable->balance = 0;
        $payable->last_payment = 0;
        $payable->last_payment_at = now();
        $payable->save();
    }
}
