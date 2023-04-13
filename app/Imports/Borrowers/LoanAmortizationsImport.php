<?php

namespace App\Imports\Borrowers;

use App\Enums\ChargeType;
use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use App\Traits\Receivable\Paymentable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LoanAmortizationsImport implements ShouldQueue, ToModel, WithCalculatedFormulas, WithChunkReading, WithHeadingRow
{
    use CollectionTrait, Importable, Paymentable;

    protected $userId, $currentLoanNo;

    private function saveAmortizationSchedule(Loan $loan, array $row)
    {
        if ($hasNoExistingAmortizationSchedule = AmortizationSchedule::where('loan_id', $loan->id)
            ->where('due_date', gmdate("Y-m-d", ((Arr::get($row, 'due_date') - 25569) * 86400)))
            ->where('total_payment', (float) Arr::get($row, 'total_payment', 0))
            ->doesntExist()
        ) {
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
                $this->collectionTransaction(
                    $amortizationSchedule,
                    $amortizationSchedule->loan->borrower->customer,
                    CollectionTransactionType::ADD(),
                    floatVal($amortizationSchedule->total_payment)
                );
            }
        }
    }

    private function saveLoanPayment($loan, $row)
    {
        switch (Arr::get($row, 'payment_amount_type')) {
            case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
                $this->makeLoanPayment($loan, $row, PaymentAmountType::LENDING_LOAN_PRINCIPAL);
                break;
            case PaymentAmountType::LENDING_LOAN_INTEREST:
                $this->makeLoanPayment($loan, $row, PaymentAmountType::LENDING_LOAN_INTEREST);
                break;
            case PaymentAmountType::LENDING_LOAN_VAT:
                $this->makeLoanPayment($loan, $row, PaymentAmountType::LENDING_LOAN_VAT);
                break;
            case 'Lending Loan ' . PaymentAmountType::PENALTY:
                $chargeRemarks = 'Lending Loan Penalty';
                $this->chargePayment($loan, ChargeType::PENALTY(), (float) Arr::get($row, 'amount_paid', 0), $chargeRemarks, $this->userId);
                break;
            default:
                $chargeRemarks = trim(Str::replace('Lending Loan', '', Arr::get($row, 'payment_amount_type'))) . ' Amount Overpaid';
                $this->chargePayment($loan, ChargeType::CHARGES(), (float) Arr::get($row, 'amount_paid', 0), $chargeRemarks, $this->userId);
                break;
        }
    }

    private function makeLoanPayment(
        Loan $loan,
        array $row,
        string $paymentAmountType
    ) {
        $selectedAmortization = CollectionTransaction::where('loan_id', $loan->id)
            ->where('due_date_at', '<=', gmdate("Y-m-d", ((Arr::get($row, 'due_date') - 25569) * 86400)))
            ->where('source_type', AmortizationSchedule::class)
            ->orderByDesc('due_date_at')
            ->first();

        $collectionTransactionAmortization = $selectedAmortization
            ? $selectedAmortization
            : CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', AmortizationSchedule::class)
            ->first();

        if ($collectionTransactionAmortization) {
            $payment = new Payment([
                'collection_transaction_id' => $collectionTransactionAmortization->id,
                'customer_id' => Borrower::select('customer_id')
                    ->where('id', $loan->borrower_id)
                    ->pluck('customer_id')->first(),
                'user_id' => $this->userId,
                'date' => gmdate("Y-m-d", ((Arr::get($row, 'due_date') - 25569) * 86400)),
                'amount' => (float) Arr::get($row, 'amount_paid', 0),
                'amount_to_words' => convertNumberToWords((float) Arr::get($row, 'amount_paid', 0)),
                'payment_type' => in_array(Arr::get($row, 'payment_type'), PaymentType::getValues())
                    ? Arr::get($row, 'payment_type') : PaymentType::CASH,
                'payment_amount_type' => $paymentAmountType
            ]);
            $payment->save();

            $this->collectionTransaction(
                $payment,
                $loan->borrower->customer,
                CollectionTransactionType::PAYMENT(),
                (float) Arr::get($row, 'amount_paid', 0),
                null,
                $paymentAmountType,
                $collectionTransactionAmortization->source_id . rand(1, 999999) . time() . $this->userId,
                $collectionTransactionAmortization->source_id
            );
        }
    }

    public function forUserId(int $userId)
    {
        $this->userId = $userId;
        return $this;
    }

    public function model(array $row)
    {
        if (!array_filter($row)) {
            return null;
        }

        $currentLoanNo = Arr::get($row, 'loan_no') ? Arr::get($row, 'loan_no') : $this->currentLoanNo;
        if ($loanNo = Arr::get($row, 'loan_no')) {
            $this->currentLoanNo = $loanNo;
        }

        if ($loan = Loan::where('loan_number', $currentLoanNo)->first()) {
            if (Arr::get($row, 'principal_amount') && Arr::get($row, 'principal_amount') > 0) {
                $this->saveAmortizationSchedule($loan, $row);
            } else {
                $this->saveLoanPayment($loan, $row);
            }
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
