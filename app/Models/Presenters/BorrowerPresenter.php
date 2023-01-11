<?php

namespace App\Models\Presenters;

use App\Models\Customer;
use App\Models\File;
use App\Models\Loan;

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

    public function getPersonnelNameAttribute(): string
    {
        $customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->customer_id)->first();

        if ($customer) {
            return $customer->personnel_name;
        }
        return 'No personnel name';
    }

    public function getCompanyAttribute(): string
    {
        $customer = Customer::select('company', 'personnel_name', 'extension_name')
            ->where('id', $this->customer_id)->first();

        if ($customer) {
            return $customer->company;
        }
        return 'No company';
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

    public function getLoanAmountAttribute()
    {
        return Loan::select('amount')->where('borrower_id', $this->id)->sum('amount');
    }

    public function getLoanFilesCountAttribute()
    {
        $loanIds = Loan::select('id')->where('borrower_id', $this->id)->pluck('id');
        return File::where('file_type', Loan::class)
            ->whereIn('file_id', $loanIds)->count();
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
