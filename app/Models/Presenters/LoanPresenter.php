<?php

namespace App\Models\Presenters;

use App\Models\Customer;

trait LoanPresenter
{
    public function getCustomerAttribute(): string
    {
        if ($customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->borrower->customer_id)->first()
        ) {
            return $customer->company . ' (' .
                (env('DISTRIBUTOR_POS') == 1 ? $customer->extension_name : $customer->personnel_name) . ')';
        }
        return 'No Customer';
    }
}
