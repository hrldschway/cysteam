<?php

namespace App\Imports\Borrowers;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Traits\CollectionTrait;
use App\Traits\Receivable\Paymentable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LoanAmortizationsImport implements ShouldQueue, ToModel, WithCalculatedFormulas, WithChunkReading, WithHeadingRow
{
    use CollectionTrait, Importable, Paymentable;

    public $userId;

    public $currentLoanNo;

    public $amortizationId;

    private function setAmortizationSchedulePayment(CollectionTransaction $collectionTransaction, array $row, float $currentPaid)
    {
        $paymentAmountType = in_array(Arr::get($row, 'payment_amount_type'), PaymentAmountType::getValues())
            ? Arr::get($row, 'payment_amount_type') : PaymentAmountType::PENALTY;

        $this->makeRepayment(
            $collectionTransaction,
            $paymentAmountType,
            $transactionCode = $collectionTransaction->source_id . rand(1, 999999) . time() . $this->userId,
            [
                'date' => gmdate("Y-m-d", ((Arr::get($row, 'due_date') - 25569) * 86400)),
                'amount' => $currentPaid,
                'payment_type' => in_array(Arr::get($row, 'payment_type'), PaymentType::getValues())
                    ? Arr::get($row, 'payment_type') : PaymentType::CASH,
                'user_id' => $this->userId
            ]
        );
    }

    private function savePayments(Loan $loan, $row)
    {
        $totalAmount = Arr::get($row, 'amount_paid', 0) ?? 0;
        foreach ($amortizationSchedules = CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', AmortizationSchedule::class)
            ->where('balance', '>', 0)
            ->where('type', CollectionTransactionType::ADD)
            ->get() as $amortizationSchedule) {

            $currentPaid = 0;
            if ($totalAmount) {
                if ($amortizationSchedule->balance > $totalAmount) {
                    $currentPaid = $totalAmount;
                    $this->setAmortizationSchedulePayment($amortizationSchedule, $row, $currentPaid);
                    $totalAmount = 0;
                } elseif ($amortizationSchedule->balance - $totalAmount <= 0) {
                    $currentPaid = $amortizationSchedule->balance;
                    $this->setAmortizationSchedulePayment($amortizationSchedule, $row, $currentPaid);
                    $totalAmount -= $amortizationSchedule->balance;
                }
            }
        }
    }

    public function forUserId(int $userId)
    {
        $this->userId = $userId;
        return $this;
    }

    public function model(array $row)
    {
        $currentLoanNo = Arr::get($row, 'loan_no') ? Arr::get($row, 'loan_no') : $this->currentLoanNo;
        if ($loanNo = Arr::get($row, 'loan_no')) {
            $this->currentLoanNo = $loanNo;
        }
        if ($loan = Loan::where('loan_number', $currentLoanNo)->first()) {
            if (Arr::get($row, 'principal_amount') && Arr::get($row, 'principal_amount') > 0) {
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
            } else {
                $this->savePayments($loan, $row);
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
