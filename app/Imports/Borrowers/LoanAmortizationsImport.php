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
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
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
                $principalAmortizations = CollectionTransaction::select(
                    'collection_transactions.*',
                    'amortizations.id as amortization_id'
                )
                    ->selectRaw('(amortizations.principal_amount - COALESCE(SUM(payments.amount), 0)) as amount_to_be_paid')
                    ->join('amortization_schedules as amortizations', 'amortizations.id', 'collection_transactions.source_id')
                    ->leftJoin('collection_transactions as payments', function ($leftJoin) {
                        $leftJoin->on('payments.reference_id', 'collection_transactions.id')
                            ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL);
                    })
                    ->where('collection_transactions.loan_id', $loan->id)
                    ->where('collection_transactions.source_type', AmortizationSchedule::class)
                    ->groupBy(
                        'amortizations.id',
                        'amortizations.principal_amount',
                        'collection_transactions.id',
                        'collection_transactions.amortization_schedule_id',
                        'collection_transactions.collection_id',
                        'collection_transactions.collection_group_id',
                        'collection_transactions.borrower_id',
                        'collection_transactions.loan_id',
                        'collection_transactions.source_id',
                        'collection_transactions.source_type',
                        'collection_transactions.due_date_at',
                        'collection_transactions.type',
                        'collection_transactions.amount',
                        'collection_transactions.remarks',
                        'collection_transactions.reference_id',
                        'collection_transactions.balance',
                        'collection_transactions.extra_parameter',
                        'collection_transactions.transaction_code',
                        'collection_transactions.payment_type',
                        'collection_transactions.created_at',
                        'collection_transactions.updated_at',
                        'collection_transactions.deleted_at'
                    )
                    ->having('amount_to_be_paid', '>', 0)
                    ->get();
                $this->makeLoanPayment($loan, $principalAmortizations, $row, PaymentAmountType::LENDING_LOAN_PRINCIPAL);
                break;
            case PaymentAmountType::LENDING_LOAN_INTEREST:
                $interestAmortizations = CollectionTransaction::select(
                    'collection_transactions.*',
                    'amortizations.id as amortization_id'
                )
                    ->selectRaw('(amortizations.interest - COALESCE(SUM(payments.amount), 0)) as amount_to_be_paid')
                    ->join('amortization_schedules as amortizations', 'amortizations.id', 'collection_transactions.source_id')
                    ->leftJoin('collection_transactions as payments', function ($leftJoin) {
                        $leftJoin->on('payments.reference_id', 'collection_transactions.id')
                            ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_INTEREST);
                    })
                    ->where('collection_transactions.loan_id', $loan->id)
                    ->where('collection_transactions.source_type', AmortizationSchedule::class)
                    ->groupBy(
                        'amortizations.id',
                        'amortizations.interest',
                        'collection_transactions.id',
                        'collection_transactions.amortization_schedule_id',
                        'collection_transactions.collection_id',
                        'collection_transactions.collection_group_id',
                        'collection_transactions.borrower_id',
                        'collection_transactions.loan_id',
                        'collection_transactions.source_id',
                        'collection_transactions.source_type',
                        'collection_transactions.due_date_at',
                        'collection_transactions.type',
                        'collection_transactions.amount',
                        'collection_transactions.remarks',
                        'collection_transactions.reference_id',
                        'collection_transactions.balance',
                        'collection_transactions.extra_parameter',
                        'collection_transactions.transaction_code',
                        'collection_transactions.payment_type',
                        'collection_transactions.created_at',
                        'collection_transactions.updated_at',
                        'collection_transactions.deleted_at'
                    )
                    ->having('amount_to_be_paid', '>', 0)
                    ->get();
                $this->makeLoanPayment($loan, $interestAmortizations, $row, PaymentAmountType::LENDING_LOAN_INTEREST);
                break;
            case PaymentAmountType::LENDING_LOAN_VAT:
                $vatAmortizations = CollectionTransaction::select(
                    'collection_transactions.*',
                    'amortizations.id as amortization_id'
                )
                    ->selectRaw('(amortizations.vat - COALESCE(SUM(payments.amount), 0)) as amount_to_be_paid')
                    ->join('amortization_schedules as amortizations', 'amortizations.id', 'collection_transactions.source_id')
                    ->leftJoin('collection_transactions as payments', function ($leftJoin) {
                        $leftJoin->on('payments.reference_id', 'collection_transactions.id')
                            ->where('payments.payment_type', PaymentAmountType::LENDING_LOAN_VAT);
                    })
                    ->where('collection_transactions.loan_id', $loan->id)
                    ->where('collection_transactions.source_type', AmortizationSchedule::class)
                    ->groupBy(
                        'amortizations.id',
                        'amortizations.vat',
                        'collection_transactions.id',
                        'collection_transactions.amortization_schedule_id',
                        'collection_transactions.collection_id',
                        'collection_transactions.collection_group_id',
                        'collection_transactions.borrower_id',
                        'collection_transactions.loan_id',
                        'collection_transactions.source_id',
                        'collection_transactions.source_type',
                        'collection_transactions.due_date_at',
                        'collection_transactions.type',
                        'collection_transactions.amount',
                        'collection_transactions.remarks',
                        'collection_transactions.reference_id',
                        'collection_transactions.balance',
                        'collection_transactions.extra_parameter',
                        'collection_transactions.transaction_code',
                        'collection_transactions.payment_type',
                        'collection_transactions.created_at',
                        'collection_transactions.updated_at',
                        'collection_transactions.deleted_at'
                    )
                    ->having('amount_to_be_paid', '>', 0)
                    ->get();
                $this->makeLoanPayment($loan, $vatAmortizations, $row, PaymentAmountType::LENDING_LOAN_VAT);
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
        EloquentCollection $collectionTransactionAmortizations,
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

    private function distributePaymentToCollectionTransactionOfAmortizationSchedules(
        Loan $loan,
        EloquentCollection $collectionTransactionAmortizations,
        Payment $payment,
        string $paymentAmountType
    ) {
        $totalAmount = object_get($payment, 'amount', 0);
        foreach ($collectionTransactionAmortizations as $collectionTransactionAmortization) {
            $currentPaid = 0;
            if ($totalAmount) {
                if ($collectionTransactionAmortization->amount_to_be_paid > $totalAmount) {
                    $currentPaid = $totalAmount;
                    $this->collectionTransaction(
                        $payment,
                        $loan->borrower->customer,
                        CollectionTransactionType::PAYMENT(),
                        $currentPaid,
                        null,
                        $paymentAmountType,
                        $collectionTransactionAmortization->source_id . rand(1, 999999) . time() . $this->userId,
                        $collectionTransactionAmortization->source_id
                    );
                    $totalAmount = 0;
                    continue;
                } else {
                    $currentPaid = $collectionTransactionAmortization->amount_to_be_paid;
                    $this->collectionTransaction(
                        $payment,
                        $loan->borrower->customer,
                        CollectionTransactionType::PAYMENT(),
                        $currentPaid,
                        null,
                        $paymentAmountType,
                        $collectionTransactionAmortization->source_id . rand(1, 999999) . time() . $this->userId,
                        $collectionTransactionAmortization->source_id
                    );
                    $totalAmount -= $collectionTransactionAmortization->amount_to_be_paid;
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
