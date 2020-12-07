<?php

namespace App\Exports;

use App\Models\Customer;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromQuery, Responsable, WithHeadings, WithMapping
{
    use Exportable;

    /**
    * It's required to define the fileName within
    * the export class when making use of Responsable.
    */
    private $fileName = 'customers.xlsx';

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
            'id',
            'company',
            'personnel_name',
            'details',
            'address',
            'contact_number',
            'email',
            'tin',
            'mode_of_payment',
            'credit_limit'
        ];
    }

    /**
     * @var \App\Models\Customer $customer
     *
     * @return array
     */
    public function map($customer): array
    {
        return [
            $customer->id,
            $customer->company,
            $customer->personnel_name,
            $customer->details,
            $customer->address,
            $customer->contact_number,
            $customer->email,
            $customer->tin,
            $customer->mode_of_payment,
            $customer->credit_limit ? $customer->credit_limit : '0',
        ];
    }
}
