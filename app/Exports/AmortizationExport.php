<?php

namespace App\Exports;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Str;

class AmortizationExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
   use Exportable;

   private $loan;

   public function __construct(Loan $loan)
    {
        $this->loan = $loan;
        $this->fileName = $this->getExportFileName();
    }

//    /**
//      * The name of file to be exported.
//      *
//      * @return string
//      */
//     private $fileName = 'loan_amortization.xlsx';

    protected function getExportFileName()
    {
        return $this->getBorrowerLoanName() . '.xlsx';
    }


    protected function getBorrowerLoanName()
    {
        $borrowerName = $this->loan->borrower->personnel_name;
        return Str::upper($borrowerName . 'Loan Amortization Schedule');
    }

    /**
     * Prepare the borrower model for querying.
     *
     * @return void
     */
    public function query()
    {
        return AmortizationSchedule::query()->where('loan_id', $this->loan->id);
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Due Date',
            'Principal Amount',
            'Interest',
            'VAT',
            'Total Payment',
            'Running Balance'
        ];
    }

    /**
     * @var \App\Models\AmortizationSchedule $amortizationSchedule
     *
     * @return array
     */
    public function map($amortizationSchedule): array
    {
        return [
            $amortizationSchedule->due_date,
            $amortizationSchedule->principal_amount,
            $amortizationSchedule->interest,
            $amortizationSchedule->vat,
            $amortizationSchedule->total_payment,
            $amortizationSchedule->running_balance
        ];
    }
}
