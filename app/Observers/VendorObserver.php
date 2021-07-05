<?php

namespace App\Observers;

use App\Models\Payable;
use App\Models\Vendor;

class VendorObserver
{
    public function created(Vendor $vendor)
    {
        $payable = new Payable();
        $payable->partner_type = get_class($vendor);
        $payable->partner_id = $vendor->id;
        $payable->balance = 0;
        $payable->last_payment = 0;
        $payable->last_payment_at = now();
        $payable->save();
    }
}
