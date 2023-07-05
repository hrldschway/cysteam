<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentTerms;
use App\Models\AdjustmentRequest;
use App\Models\CancelTransaction;
use App\Models\Cart;
use App\Models\Loan;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\LoanPenalty;
use App\Models\Payment;
use App\Models\AmortizationSchedule;
use App\Models\CollectionGroup;
use App\Traits\Lending\Loanable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

trait CollectionTrait
{
    use Loanable;

    public function collectionTransaction(Model $model, Customer $customer, CollectionTransactionType $type, $amount = 0, $due_date_at = null, $remarks = '', $transaction_code = null, $amortization_schedule_id = null, $extraData = null)
    {
        DB::transaction(function () use ($model, $customer, $type, $amount, $due_date_at, $remarks, $transaction_code, $amortization_schedule_id, $extraData) {
            $collection = $this->getCollection($customer);
            $amount = $amount <> 0 ? $amount : $model->amount;

            $collectionTransaction = new CollectionTransaction;
            $collectionTransaction->collection_id = $collection->id;
            $collectionTransaction->source_id = $model->id;
            $collectionTransaction->source_type = get_class($model);
            $collectionTransaction->amount = max($amount, 0);
            $collectionTransaction->balance = max($amount, 0);
            $collectionTransaction->type = $type;
            $collectionTransaction->remarks = $remarks;

            switch ($collectionTransaction->source_type) {
                case Cart::class:
                    if ($model->payment_type == CartPaymentType::CREDIT()) {
                        $collectionTransaction->balance = $amount;
                        if ($model->due_date_at) {
                            $collectionTransaction->due_date_at = $model->due_date_at;
                        } else if ($model->customer->payment_terms) {
                            $due_date_at = $this->setCartDueDate($model);
                            $collectionTransaction->due_date_at = $due_date_at;
                        }
                    }
                    $collectionTransaction->save();
                    $this->updateCollection($collection);
                    break;
                case Payment::class:
                    $collectionTransaction->reference_id = $model->collection_transaction_id;
                    $paymentCollectionTransaction = CollectionTransaction::find($model->collection_transaction_id);
                    $collectionTransaction->collection_group_id = $paymentCollectionTransaction->collection_group_id;

                    $collection->last_payment = $amount;
                    $collection->last_payment_at = now();

                    $parentCollectionTransaction = CollectionTransaction::find($model->collection_transaction_id);

                    $collectionTransaction->balance = max($parentCollectionTransaction->balance, 0);
                    $collectionTransaction->transaction_code = $transaction_code;
                    $collectionTransaction->payment_type = $model->payment_amount_type ? $model->payment_amount_type : $remarks;
                    $collectionTransaction->due_date_at = $model->date;
                    $collectionTransaction->amortization_schedule_id = $amortization_schedule_id;
                    $collectionTransaction->save();

                    $parentCollectionTransaction->balance = max($parentCollectionTransaction->balance - $amount, 0);
                    $parentCollectionTransaction->collection_group_id = $collectionTransaction->collection_group_id;
                    $parentCollectionTransaction->save();

                    // if ($parentCollectionTransaction->source_type = AmortizationSchedule::class ||
                    //     $parentCollectionTransaction->source_type = LoanPenalty::class
                    // ) {
                    //     $collectionTransaction->borrower_id = $parentCollectionTransaction->borrower_id;
                    //     $collectionTransaction->loan_id = $parentCollectionTransaction->loan_id;
					// 	$loan = Loan::find($parentCollectionTransaction->loan_id);

					// 	if (!$loan) {
					// 		break;
					// 	}

                    //     $loanAmount = 0;
                    //     switch ($collectionTransaction->payment_type) {
                    //         case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
                    //             $loanAmount = (float) Loan::select('amount')
                    //                 ->where('id', $collectionTransaction->loan_id)
                    //                 ->pluck('amount')
                    //                 ->first();
                    //             break;
                    //         case PaymentAmountType::LENDING_LOAN_INTEREST:
                    //             $loanAmount = (float) AmortizationSchedule::selectRaw(
                    //                 'SUM(amortization_schedules.interest) AS interest'
                    //             )
                    //                 ->where('amortization_schedules.loan_id', $collectionTransaction->loan_id)
                    //                 ->pluck('interest')
                    //                 ->first();
                    //             break;
                    //         case PaymentAmountType::LENDING_LOAN_VAT:
                    //             $loanAmount = AmortizationSchedule::selectRaw(
                    //                 'SUM(amortization_schedules.vat) AS vat'
                    //             )
                    //                 ->where('amortization_schedules.loan_id', $collectionTransaction->loan_id)
                    //                 ->pluck('vat')
                    //                 ->first();
                    //             break;
                    //     }

                    //     $paidAmount = CollectionTransaction::selectRaw('COALESCE(SUM(amount), 0) AS paid_amount')
                    //         ->where('loan_id', $collectionTransaction->loan_id)
                    //         ->where('payment_type', $collectionTransaction->payment_type)
                    //         ->where('source_type', Payment::class)
                    //         ->where('type', CollectionTransactionType::PAYMENT)
                    //         ->where('due_date_at', '<=', $collectionTransaction->due_date_at)
                    //         ->pluck('paid_amount')
                    //         ->first();

					// 	// Todo: column to drop
                    //     $collectionTransaction->loan_balance = ($loanAmount - ($paidAmount + $amount));
                        
					// 	if ($extraData) {
					// 		$collectionTransaction->principal_balance = $extraData['principal_balance'];
					// 		$collectionTransaction->interest_balance = $extraData['interest_balance'];
					// 		$collectionTransaction->vat_balance = $extraData['vat_balance'];
					// 		$collectionTransaction->save();
					// 	}

					// 	$loan->balance = $loan->amount - $loan->paid_principal_amount;
					// 	$loan->save();

					// 	if ($loan->balance <= 0) {
					// 		$this->completeAmortizationSchedules($loan);
					// 		$loan->state = LoanState::FULLY_PAID;
					// 		$loan->save();
					// 	}
                    // }

					if ($parentCollectionTransaction->source_type !== AmortizationSchedule::class) {
                    	$this->updateCollection($collection);
					}
                    break;
                case Debt::class:
                    $collectionTransaction->balance = $model->amount_due;
                    $collectionTransaction->due_date_at = $model->due_date_at;
                    $collectionTransaction->remarks = $model->remarks;
                    $collectionTransaction->save();

                    $this->updateCollection($collection);
                    break;

                case LoanPenalty::class:
                    $collectionTransaction->borrower_id = $model->loan->borrower_id;
                    $collectionTransaction->loan_id = $model->loan->id;
                    $collectionTransaction->balance = $amount;
                    $collectionTransaction->remarks = $model->description;
                    $collectionTransaction->extra_parameter = $model->charge_type;
                    $collectionTransaction->payment_type = $model->charge_type;
                    $collectionTransaction->amortization_schedule_id = $amortization_schedule_id;
                    $collectionTransaction->due_date_at = $due_date_at;

                    $loan = Loan::find($model->loan->id);

                    if ($loan->loan_number) {
                        $collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
                        $collectionTransaction->collection_group_id = $collectionGroup->id;
                    }

                    $collectionTransaction->save();

                    $this->updateCollection($collection);
                    break;

                case CancelTransaction::class:
                    $collectionTransaction->reference_id = $model->source_id;

                    $updateCollectionTransaction = CollectionTransaction::find($model->source_id);
                    $updateCollectionTransaction->reference_id = $model->source_id;
                    $updateCollectionTransaction->source_id = $model->source_id;
                    $updateCollectionTransaction->source_type = CancelTransaction::class;
                    $updateCollectionTransaction->type = CollectionTransactionType::CANCEL;
                    $updateCollectionTransaction->balance = 0;
                    $updateCollectionTransaction->remarks = $remarks ? $remarks : '';
                    $updateCollectionTransaction->save();
                    break;
                case AdjustmentRequest::class:
                    $reference = CollectionTransaction::where('source_id', $model->adjustment->transaction->id)
                        ->where('source_type', Cart::class)->first();

                    $collectionTransaction->reference_id = $reference->id;
                    $reference->balance = $collectionTransaction->type == CollectionTransactionType::CREDIT_ADJUSTMENT
                        ? $reference->balance - $amount
                        : $reference->balance + $amount;
                    $reference->save();

                    $this->updateCollection($collection);
                    break;

                case AmortizationSchedule::class:
                    $collectionTransaction->borrower_id = $model->loan->borrower_id;
                    $collectionTransaction->loan_id = $model->loan->id;
                    $collectionTransaction->amortization_schedule_id = $model->id;
                    $collectionTransaction->balance = (float) $amount;
                    $collectionTransaction->amount = (float) $amount;
                    $collectionTransaction->remarks = 'Amortization schedule ' . $model->due_date;
                    $collectionTransaction->due_date_at = $model->due_date;
					$collectionTransaction->principal_balance = $model->principal_amount;
					$collectionTransaction->interest_balance = $model->interest;
					$collectionTransaction->vat_balance = $model->vat;

                    $loan = Loan::find($model->loan->id);

                    if ($loan->loan_number) {
                        $collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
                        $collectionTransaction->collection_group_id = $collectionGroup->id;
                    }

                    $collectionTransaction->save();

                    $this->updateCollection($collection);
                    break;
            }
        });
    }

    public function setCartDueDate(Cart $cart)
    {
        $due_date_at = null;
        if ($cart->customer->payment_terms == PaymentTerms::EOM) {
            $cart->due_date_at = Carbon::now()->endOfMonth()->toDateString();
            $due_date_at = Carbon::now()->endOfMonth()->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_7) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_10) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_14) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_15) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_20) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_30) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_60) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();
        } elseif ($cart->customer->payment_terms == PaymentTerms::NET_90) {
            $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();
            $due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();
        }

        if ($due_date_at !== null) {
            $cart->save();
        }

        return $due_date_at;
    }

    protected function updateCollection(Collection $collection)
    {
        $addedTransactions = (float) CollectionTransaction::selectRaw('SUM(amount) as total')
            ->where('type', CollectionTransactionType::ADD)
            ->where('collection_id', $collection->id)
            ->pluck('total')->first();

        $payments = (float) CollectionTransaction::selectRaw('SUM(collection_transactions.amount) as payment')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('cancelled.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.collection_id', $collection->id)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereNull('cancelled.id')
            ->pluck('payment')->first();

        $creditAdjustments = (float) CollectionTransaction::selectRaw('SUM(amount) as credit')
            ->where('type', CollectionTransactionType::CREDIT_ADJUSTMENT)
            ->where('collection_id', $collection->id)
            ->pluck('credit')->first();

        $debitAdjustments = (float) CollectionTransaction::selectRaw('SUM(amount) as debit')
            ->where('type', CollectionTransactionType::DEBIT_ADJUSTMENT)
            ->where('collection_id', $collection->id)
            ->pluck('debit')->first();

        $collection->balance = ($addedTransactions + $debitAdjustments) - ($payments + $creditAdjustments);

        $collection->update();
    }

    protected function getCollection(Customer $customer): Collection
    {
        $collection = Collection::where('customer_id', $customer->id)->first();

        if (!$collection) {
            $collection = new Collection;
            $collection->customer_id = $customer->id;
            $collection->balance = 0;
            $collection->save();
        }

        return $collection;
    }
}
