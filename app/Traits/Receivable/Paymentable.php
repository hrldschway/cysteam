<?php

namespace App\Traits\Receivable;

use App\Enums\ChargeType;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

trait Paymentable
{
    use CollectionTrait;

    public function makeRepayment(CollectionTransaction $collectionTransaction, string $paymentAmountType, string $transactionCode, array $paymentAttrs)
    {
        if ($customer = Customer::where(
            'id',
            $collectionTransaction->collection()
                ->select('customer_id')
                ->pluck('customer_id')->first()
        )
            ->first()
        ) {
            $payment = new Payment();
            $payment->collection_transaction_id = $collectionTransaction->id;
            $payment->customer_id = $customer->id;
            $payment->user_id = Arr::get($paymentAttrs, 'user_id');
            $payment->date = Carbon::parse(Arr::get($paymentAttrs, 'date'))->format('Y-m-d');
            $payment->amount = Arr::get($paymentAttrs, 'amount', 0);
            $payment->amount_to_words = convertNumberToWords(Arr::get($paymentAttrs, 'amount', 0));
            $payment->payment_type = Arr::get($paymentAttrs, 'payment_type');
            $payment->payment_amount_type = $paymentAmountType;
            $payment->save();

            $this->collectionTransaction($payment, $customer, CollectionTransactionType::PAYMENT(), $payment->amount, null, $paymentAmountType, $transactionCode, $collectionTransaction->source_id);

            $amortizationAmount = CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_amortization')
                ->where('collection_transactions.loan_id', $collectionTransaction->loan_id)
                ->where('collection_transactions.source_type', AmortizationSchedule::class)
                ->pluck('total_amortization')
                ->first();

            $paidAmount = CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_paid')
                ->join('payments', 'payments.id', 'collection_transactions.source_id')
                ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                    $leftJoin->on('collection_transactions.source_id', 'cancelled.source_id')
                        ->where('cancelled.type', CollectionTransactionType::CANCEL);
                })
                ->where('collection_transactions.loan_id', $collectionTransaction->loan_id)
                ->where('collection_transactions.source_type', Payment::class)
                ->where('payments.payment_amount_type', '!=', PaymentAmountType::PENALTY)
                ->whereNull('cancelled.id')
                ->pluck('total_paid')
                ->first();

            $loan = Loan::find($collectionTransaction->loan_id);
            $loan->state = (($amortizationAmount - $paidAmount) == 0)
                ? LoanState::FULLY_PAID : LoanState::OPEN;
            $loan->save();
        }
    }

    public function chargePayment(
        Loan $loan,
        ChargeType $chargeType,
        float $amount,
        string $datePaid,
        int $userId,
        ?bool $isSubmitted = false,
        ?string $remarks = null
    ) {
        if (
            $customer = Customer::where(
                'id',
                $loan->borrower()->select('customer_id')
                    ->pluck('customer_id')->first()
            )->first()
        ) {
            $loanPenalty = new LoanPenalty([
                'loan_id' => $loan->id,
                'charge_type' => $chargeType,
                'description' => $remarks ?? 'n/a',
                'amount' => $amount,
                'user_id' => $userId,
                'is_submitted' => $isSubmitted
            ]);
            $loanPenalty->save();

            $amortizationScheduleId = CollectionTransaction::select('amortization_schedule_id')
                ->where('loan_id', $loan->id)
                ->where('source_type', AmortizationSchedule::class)
                ->where('due_date_at', '>=', $datePaid)
                ->pluck('amortization_schedule_id')
                ->first();

            $this->collectionTransaction($loanPenalty, $customer, CollectionTransactionType::PAYMENT(), $amount, $datePaid, $remarks, null, $amortizationScheduleId);
        }
    }

    public function automateLoanPenalty(CollectionTransaction $amortizationCollectionTransaction)
    {
        if ($customer = Customer::where('id', $amortizationCollectionTransaction->collection()
            ->select('customer_id')->pluck('customer_id')->first())->first()) {
            $loanPenalty = new LoanPenalty([
                'amortization_schedule_id' => $amortizationCollectionTransaction->amortization_id,
                'loan_id' => $amortizationCollectionTransaction->loan_id,
                'charge_type' => ChargeType::PENALTY,
                'description' => 'Automated Loan Penalty for date of ' . $amortizationCollectionTransaction->amortization_date,
                'amount' => $amortizationCollectionTransaction->penalty,
                'is_submitted' => true,
                'is_automated' => true
            ]);
            $loanPenalty->save();
            $this->collectionTransaction(
                $loanPenalty,
                $customer,
                CollectionTransactionType::ADD(),
                $amortizationCollectionTransaction->penalty,
                'Automated Loan Penalty for date of ' . $amortizationCollectionTransaction->amortization_date
            );
        }
    }

    public function revertPayment(CollectionTransaction $paymentCollectionTransaction)
    {
        try {
            DB::beginTransaction();
            if ($paymentCollectionTransaction->source_type == Payment::class) {
                $cancelCollectionTransactionPayment = $paymentCollectionTransaction->replicate([
                    'type',
                    'extra_parameter',
                    'transaction_code',
                    'payment_type',
                    'deleted_at'
                ]);
                $cancelCollectionTransactionPayment->type = CollectionTransactionType::CANCEL;
                $cancelCollectionTransactionPayment->save();

                if ($collectionTransaction = CollectionTransaction::find($paymentCollectionTransaction->reference_id)) {
                    $collectionTransaction->balance += $paymentCollectionTransaction->amount;
                    $collectionTransaction->save();
                }

                if ($collection = Collection::find($paymentCollectionTransaction->collection_id)) {
                    $lastPayment = CollectionTransaction::select(
                        'collection_transactions.amount',
                        'payments.date'
                    )
                        ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                            $leftJoin->on('cancelled.id', 'collection_transactions.source_id')
                                ->where('cancelled.type', CollectionTransactionType::CANCEL);
                        })
                        ->join('payments', 'payments.id', 'collection_transactions.source_id')
                        ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                        ->where('collection_transactions.collection_id', $collection->id)
                        ->orderByDesc('payments.date')
                        ->first();

                    $collection->balance += $paymentCollectionTransaction->amount;
                    $collection->last_payment = object_get($lastPayment, 'amount');
                    $collection->last_payment_at = object_get($lastPayment, 'date');
                    $collection->save();
                }

                if ($loan = Loan::where('id', $paymentCollectionTransaction->loan_id)->first()) {
                    $paidAmount = CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_paid')
                        ->join('payments', 'payments.id', 'collection_transactions.source_id')
                        ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                            $leftJoin->on('collection_transactions.source_id', 'cancelled.source_id')
                                ->where('cancelled.type', CollectionTransactionType::CANCEL);
                        })
                        ->where('collection_transactions.loan_id', $collectionTransaction->loan_id)
                        ->where('collection_transactions.source_type', Payment::class)
                        ->where('payments.payment_amount_type', '!=', PaymentAmountType::PENALTY)
                        ->whereNull('cancelled.id')
                        ->pluck('total_paid')
                        ->first();

                    $loan->balance = $loan->amount - $paidAmount;
                    $loan->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
}
