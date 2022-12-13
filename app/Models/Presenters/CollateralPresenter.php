<?php

namespace App\Models\Presenters;

use App\Enums\CollateralTypeEnum;
use App\Models\Customer;

trait CollateralPresenter
{
    public function getIsOthersAttribute(): bool
    {
        return $this->collateral_type === CollateralTypeEnum::OTHERS;
    }

    public function getCustomerAttribute(): string
    {
        if ($customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->loan->borrower->customer_id)->first()
        ) {
            return $customer->company;
            return $customer->company . ' (' .
                (env('DISTRIBUTOR_POS') == 1 ? $customer->extension_name : $customer->personnel_name) . ')';
        }
        return 'No Customer';
    }
}
