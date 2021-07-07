<?php

namespace App\Exports;

use App\Models\Payable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayableExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

     /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Payable.xlsx';

    public function query()
    {
        return Payable::query();
    }

    public function headings(): array
    {
        return [
            'Partner',
            'Balance',
            'Last Payment',
            'Date of Last Payment',
        ];
    }

    public function map($payable): array
    {
        $partner = $payable->source->partner 
            ? $payable->source->partner->name : null;

        return [
            $partner,
            $payable->amount,
            $payable->balance,
            $payable->last_payment,
            $payable->last_payment_at,
        ];
    }
}
