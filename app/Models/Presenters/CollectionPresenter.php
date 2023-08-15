<?php

namespace App\Models\Presenters;

use App\Models\Customer;
use App\Models\File;

trait CollectionPresenter
{
    public function getNameAttribute(): string
    {
        $customer = Customer::select('name')
            ->where('id', $this->customer_id)->first();
        return object_get($customer, 'name', 'No Customer');
    }

    public function getCompanyAttribute(): string
    {
        $customer = Customer::select('company')
            ->where('id', $this->customer_id)->first();

        if ($customer) {
            return $customer->company ?? '';
        }
    }

    public function getAddressAttribute(): string
    {
        $customer = Customer::select('street', 'municipality_id', 'barangay_id')
            ->where('id', $this->customer_id)->first();

        if ($customer->street || $customer->barangay || $customer->municipality) {
            if ($customer->street && !$customer->barangay && !$customer->municipality) {
                $customerStreet = $customer->street ? $customer->street : '';
            } else {
                $customerStreet = $customer->street ? $customer->street . ', ' : '';
            }
            $customerBarangay = $customer->barangay ? $customer->barangay->name . ', ' : '';
            $customerMunicipality = $customer->municipality ? $customer->municipality->name : '';

            return $customerStreet . $customerBarangay . $customerMunicipality;
        }

        return '';
    }

    public function getImageAttribute()
    {
        $file = File::where('file_id', $this->customer_id)->where('file_type', Customer::class)->first();

        if ($file) {
            return $file->url;
        }

        return null;
    }
}
