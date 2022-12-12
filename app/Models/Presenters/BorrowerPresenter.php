<?php

namespace App\Models\Presenters;

use App\Models\Customer;

trait BorrowerPresenter
{
    public function getNameAttribute(): string
    {
        $customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->customer_id)->first();

        if ($customer) {
            return $customer->company . ' (' .
                (env('DISTRIBUTOR_POS') == 1 ? $customer->extension_name : $customer->personnel_name) . ')';
        }
        return 'No Customer';
    }
}
