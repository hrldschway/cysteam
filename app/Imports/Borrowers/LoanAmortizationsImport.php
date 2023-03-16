<?php

namespace App\Imports\Borrowers;

use App\Enums\CollectionTransactionType;
use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Traits\CollectionTrait;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LoanAmortizationsImport implements ShouldQueue, ToModel, WithCalculatedFormulas, WithChunkReading, WithHeadingRow
{
    use CollectionTrait, Importable;

    public $currentLoanNo;

    public $amortizationId;

    public function model(array $row)
    {
        if ($loanNo = Arr::get($row, 'loan_no')) {
            $this->currentLoanNo = $loanNo;
        }
        $currentLoanNo = Arr::get($row, 'loan_no') ? Arr::get($row, 'loan_no') : $this->currentLoanNo;
        if ($loan = Loan::where('loan_number', $currentLoanNo)->first()) {
            if (Arr::get($row, 'principal_amount')) {
                $amortizationSchedule = new AmortizationSchedule([
                    'loan_id' => $loan->id,
                    'year' => Arr::get($row, 'year'),
                    'month' => Arr::get($row, 'month'),
                    'due_date' => gmdate("Y-m-d", ((Arr::get($row, 'due_date') - 25569) * 86400)),
                    'principal_amount' => (float) Arr::get($row, 'principal_amount'),
                    'interest' => (float) Arr::get($row, 'interest'),
                    'vat' => (float) Arr::get($row, 'vat'),
                    'total_payment' => (float) Arr::get($row, 'total_payment'),
                    'running_balance' => (float) Arr::get($row, 'running_balance'),
                ]);
                $amortizationSchedule->save();

                if ($amortizationSchedule->id) {
                    $this->collectionTransaction($amortizationSchedule, $amortizationSchedule->loan->borrower->customer, CollectionTransactionType::ADD(), floatVal($amortizationSchedule->total_payment));
                }
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
