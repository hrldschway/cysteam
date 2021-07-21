<?php

namespace App\Exports;

use App\Models\Payable;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayableExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
        return Payable::whereHas('partner')->where('balance', '>', 0)->orderByDesc('balance');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Partner',
            'Balance',
            'Last Payment',
            'Date of Last Payment',
        ];
    }

    /**
     * @var \App\Models\Payable $payable
     *
     * @return array
     */
    public function map($payable): array
    {
        $partner = $payable->partner 
            ? $payable->partner->name : null;

        return [
            $partner,
            $payable->balance,
            $payable->last_payment,
            $payable->last_payment_at,
        ];
    }
}
