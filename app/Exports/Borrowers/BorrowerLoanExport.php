<?php

namespace App\Exports\Borrowers;

use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BorrowerLoanExport implements FromQuery, Responsable, ShouldAutoSize, ShouldQueue, WithHeadings, WithMapping
{
    use Exportable;

    private $fileName;

    public function __construct()
    {
        $this->fileName = Carbon::today()->format('Y-m-d') . '-borrower-loans.xlsx';
    }

    public function query()
    {
        return Loan::query();
    }

    public function headings(): array
    {
        return [
            'Loan No',
            'Customer',
            'Year',
            'Month',
            'Due Date',
            'Principal Amount',
            'Interest',
            'VAT',
            'Total Payment',
            'Running Balance',
            'Amount Paid',
            'Payment Amount Type',
            'Payment Type',
            'Bank',
            'Cheque No'
        ];
    }

    public function map($loan): array
    {
        $loanRows = collect([
            [
                $loan->loan_number,
                $loan->borrower->name
            ]
        ]);
        foreach ($loan->amortizationSchedules as $amortization) {
            $loanRows->push(
                [
                    null,
                    null,
                    $amortization->year,
                    $amortization->month,
                    $amortization->due_date,
                    $amortization->principal_amount,
                    $amortization->interest,
                    $amortization->vat,
                    $amortization->total_payment,
                    $amortization->running_balance
                ]
            );
            if ($collectionTransaction = CollectionTransaction::where('source_type', AmortizationSchedule::class)
                ->where('source_id', $amortization->id)->first()
            ) {
                foreach ($payments = Payment::where('collection_transaction_id', $collectionTransaction->id)
                    ->get() as $payment) {
                    $loanRows->push(
                        [
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            null,
                            $payment->amount,
                            $payment->payment_amount_type,
                            $payment->payment_type,
                            $payment->bank,
                            $payment->check_number
                        ]
                    );
                }
            }
        }
        return $loanRows->toArray();
    }
}
