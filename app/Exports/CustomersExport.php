<?php

namespace App\Exports;

use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Customers.xlsx';

    /**
     * Prepare the customer model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Customer::query();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Id',
            'Company',
            'Personnel Name',
            'Extension Name',
            'Customer Category',
            'Details',
            'Address',
            'Contact Number',
            'Email',
            'Tin',
            'Mode of Payment',
            'Credit Limit'
        ];
    }

    /**
     * @var \App\Models\Customer $customer
     *
     * @return array
     */
    public function map($customer): array
    {
        $municipality = $customer->municipality ? $customer->municipality->name : '';
        $barangay = $customer->barangay ? $customer->barangay->name : '';
        $street = $customer->street ? $customer->street : '';

        $address = $street . ' ' . $municipality . ' ' . $barangay;


        return [
            $customer->id,
            $customer->company,
            $customer->personnel_name,
            $customer->extension_name,
            $customer->customerCategory ? $customer->customerCategory->category : '',
            $customer->details,
            $address,
            $customer->contact_number,
            $customer->email,
            $customer->tin,
            $customer->mode_of_payment,
            $customer->credit_limit ? $customer->credit_limit : '0',
        ];
    }
}
