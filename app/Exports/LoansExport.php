<?php

namespace App\Exports;

use App\Models\Borrower;
use App\Models\Loan;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Str;

class LoansExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    private $selectedState;

    private $borrower;

    public function __construct(Request $request, Borrower $borrower, $selectedState = 'All')
    {
        $this->request = $request;
        $this->borrower = $borrower;
        $this->selectedState = $selectedState;
        $this->fileName = $this->getExportFileName();
    }

    protected function getExportFileName()
    {
        return $this->getBorrowerLoanName() . '.xlsx';
    }

    protected function getBorrowerLoanName()
    {
        $borrowerName = $this->borrower->name;
        return Str::upper($borrowerName . ' Loans');
    }

    /**
     * Prepare the loan model for querying.
     *
     * @return void
     */
    public function query()
    {
        $selectedState = $this->request->selectedState;

        return Loan::query()->where('borrower_id', $this->borrower->id)
            ->when($selectedState != 'All', function ($query) use($selectedState) {
                $query->where('state', $selectedState);
            });
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Loan No.',
            'Amount',
            'Total Interest',
            'Total Vat',
            'Total Amount',
            'Terms Type',
            'Terms',
            'Repayment Frequency',
            'Total Balance',
            'State'
        ];
    }

    /**
     * @var \App\Models\Loan $loan
     *
     * @return array
     */
    public function map($loan): array
    {
        return [
            $loan->loan_number,
            $loan->amount,
            $loan->total_interest,
            $loan->total_vat,
            $loan->total_amount,
            $loan->terms_type,
            $loan->terms,
            $loan->repayment_frequency,
            $loan->balance,
            $loan->state
        ];
    }
}
