<?php

namespace App\Traits\Receivable;

use App\Enums\ChargeType;
use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;
use App\Models\WalletTransaction;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

trait Paymentable
{
    use CollectionTrait;

    public function makeRepayment(CollectionTransaction $collectionTransaction, Loan $loan, string $paymentAmountType, string $transactionCode, array $paymentAttrs)
    {
        if ($customer = Customer::where('id', $collectionTransaction->collection()->select('customer_id')->pluck('customer_id')->first())->first()) {
            $payment = new Payment([
                'collection_transaction_id' => $collectionTransaction->id,
                'customer_id' => $customer->id,
                'user_id' => Arr::get($paymentAttrs, 'user_id'),
                'date' => Carbon::parse(Arr::get($paymentAttrs, 'date'))->format('Y-m-d'),
                'amount' => Arr::get($paymentAttrs, 'amount', 0),
                'amount_to_words' => convertNumberToWords((float) Arr::get($paymentAttrs, 'amount', 0)),
                'payment_type' => Arr::get($paymentAttrs, 'payment_type'),
                'payment_amount_type' => $paymentAmountType
            ]);
            $payment->save();

            $this->loanPaymentCollectionTransaction($collectionTransaction, $payment, $loan, $customer, CollectionTransactionType::PAYMENT(), $collectionTransaction->amortization_schedule_id, $transactionCode, $paymentAmountType);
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

    public function automateLoanPenalty(CollectionTransaction $collectionTransaction)
    {
		DB::beginTransaction();
		try {
			
			
			DB::commit();
		} catch (\Exception $e) {
			DB::rollBack();
		} catch (\Throwable $th) {
			DB::rollBack();
		}
    }

    public function revertPayment(CollectionTransaction $paymentCollectionTransaction)
    {
        try {
            DB::beginTransaction();
            if ($paymentCollectionTransaction->source_type == Payment::class) {
                $paymentCollectionTransaction->type = CollectionTransactionType::CANCEL;
                $paymentCollectionTransaction->save();

                if ($collectionTransaction = CollectionTransaction::find($paymentCollectionTransaction->reference_id)) {
                    if ($collectionTransaction->source_type == AmortizationSchedule::class) {
                        $amortizationSchedule = AmortizationSchedule::where('loan_id', $collectionTransaction->loan_id)
                            ->where('due_date', $collectionTransaction->due_date_at)->first();
    
                        switch ($paymentCollectionTransaction->payment_type) {
                            case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
                                $collectionTransaction->principal_balance += $amortizationSchedule->latest_principal;
                                $collectionTransaction->balance += $collectionTransaction->principal_balance;
                                break;
                            case PaymentAmountType::LENDING_LOAN_INTEREST:
                                $collectionTransaction->interest_balance += $amortizationSchedule->latest_interest;
                                $collectionTransaction->balance += $collectionTransaction->interest_balance;
                                break;
                            case PaymentAmountType::LENDING_LOAN_VAT:
                                $collectionTransaction->vat_balance += $amortizationSchedule->latest_vat;
                                $collectionTransaction->balance += $collectionTransaction->vat_balance;
                                break;
                        }
                    } else {
                        $collectionTransaction->balance += $paymentCollectionTransaction->amount;
                    }

                    $collectionTransaction->save();
                }

                if ($payment = Payment::find($paymentCollectionTransaction->source_id)) {
                    if (!env('LENDING') && $payment->walletTransactions()->count() > 1) {
                        $walletTransactions = $payment->walletTransactions()->orderBy('id')->get();
                        foreach($walletTransactions as $walletTransaction) {
                            $paymentWalletTransaction = WalletTransaction::where('source_id', $payment->id)
                                ->where('source_type', Payment::class)->first();
                            $paymentWalletTransaction->delete();
                            
                            $oldWalletTransaction = WalletTransaction::where('source_id', $walletTransaction->source_id)
                                ->where('source_type', $walletTransaction->source_type)
                                ->where('type', 'fund')
                                ->first();
    
                            $oldWalletTransaction->remaining_amount += $walletTransaction->amount; 
                            $oldWalletTransaction->save();
                            $walletTransaction->delete();
                        }
                    }
                }

                if ($collection = Collection::find($paymentCollectionTransaction->collection_id)) {
                    $lastPayment = CollectionTransaction::select(
                        'collection_transactions.amount',
                        'payments.date'
                    )
                        ->join('payments', 'payments.id', 'collection_transactions.source_id')
                        ->where('collection_transactions.source_type', Payment::class)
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
                    $paidPrincipalAmount = CollectionTransaction::selectRaw(
                        'COALESCE(SUM(collection_transactions.amount), 0) AS paid_principal'
                    )
                        ->where('source_type', Payment::class)
                        ->where('type', CollectionTransactionType::PAYMENT)
                        ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                        ->where('loan_id', $loan->id)
                        ->pluck('paid_principal')
                        ->first();

                    $loan->balance = $loan->amount - $paidPrincipalAmount;
                    $loan->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'Transaction failed!',
            ]);
            DB::rollBack();
        } catch (\Exception $e) {
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'Transaction failed!',
            ]);
            DB::rollBack();
        }
    }
}
