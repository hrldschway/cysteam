<?php

namespace App\Exports;

use App\Models\Borrower;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowerExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'Borrowers.xlsx';

    /**
     * Prepare the borrower model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Borrower::query();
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
            'Name',
            'Mobile Number',
            'Email',
            'Address',
            'Working Status',
            'Total Loan Amount',
            'Total Payment',
            'Total Balance'
        ];
    }

    /**
     * @var \App\Models\Borrower $borrower
     *
     * @return array
     */
    public function map($borrower): array
    {
        $municipality = $borrower->customer->municipality ? $borrower->customer->municipality->name : '';
        $barangay = $borrower->customer->barangay ? $borrower->customer->barangay->name : '';
        $street = $borrower->customer->street ? $borrower->customer->street : '';

        $address = $street . ' ' . $municipality . ' ' . $barangay;


        return [
            $borrower->id,
            $borrower->name,
            $borrower->customer->contact_number,
            $borrower->customer->email,
            $address,
            $borrower->working_status,
            $borrower->loan_amount,
            $borrower->loans->sum('total_amount'),
            $borrower->loans->sum('balance') 

        ];
    }
}
