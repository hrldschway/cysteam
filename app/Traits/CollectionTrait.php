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
                    // $this->updateCollection($collection);
                    break;
                case Payment::class:
                    $collectionTransaction->reference_id = $model->collection_transaction_id;
                    $paymentCollectionTransaction = CollectionTransaction::find($model->collection_transaction_id);
                    $collectionTransaction->collection_group_id = $paymentCollectionTransaction->collection_group_id;

                    $collection->last_payment = $amount;
                    $collection->last_payment_at = now();

                    $collectionTransaction->balance = 0;
                    $collectionTransaction->transaction_code = $transaction_code;
                    $collectionTransaction->payment_type = $model->payment_amount_type ? $model->payment_amount_type : $remarks;
                    $collectionTransaction->due_date_at = $model->date;
                    $collectionTransaction->amortization_schedule_id = $amortization_schedule_id;
                    $collectionTransaction->save();

					//Update parent collection balance
					$parentCollectionTransaction = CollectionTransaction::find($model->collection_transaction_id);

					// Get all payment made for this collection transaction
					$totalAmountPayment = CollectionTransaction::where('reference_id', $parentCollectionTransaction->id)->where('source_type', Payment::class)->where('type', 'payment')->whereNull('deleted_at')->sum('amount');
					$parentCollectionTransaction->balance = max($parentCollectionTransaction->amount - $totalAmountPayment, 0);
					$parentCollectionTransaction->save();
                    break;
                case Debt::class:
                    $collectionTransaction->balance = $model->amount_due;
                    $collectionTransaction->due_date_at = $model->due_date_at;
                    $collectionTransaction->remarks = $model->remarks;
                    $collectionTransaction->save();

                    // $this->updateCollection($collection);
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
					$collectionTransaction->reference_id = $due_date_at;

                    $loan = Loan::find($model->loan->id);

                    if ($loan->loan_number) {
                        $collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
                        $collectionTransaction->collection_group_id = $collectionGroup->id;
                    }

                    $collectionTransaction->save();

                    // $this->updateCollection($collection);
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

                    // $this->updateCollection($collection);
                    break;

                case AmortizationSchedule::class:
                    $collectionTransaction->borrower_id = $model->loan->borrower_id;
                    $collectionTransaction->loan_id = $model->loan->id;
                    $collectionTransaction->amortization_schedule_id = $model->id;
                    $collectionTransaction->balance = (float) $amount;
                    $collectionTransaction->amount = (float) $amount;
                    $collectionTransaction->remarks = 'Amortization schedule ' . $model->due_date;
                    $collectionTransaction->due_date_at = $model->due_date;
					$collectionTransaction->original_due_date_at = $model->due_date;
					$collectionTransaction->principal_balance = $model->principal_amount;
					$collectionTransaction->interest_balance = $model->interest;
					$collectionTransaction->vat_balance = $model->vat;

                    $loan = Loan::find($model->loan->id);

                    if ($loan->loan_number) {
                        $collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
                        $collectionTransaction->collection_group_id = $collectionGroup->id;
                    }

                    $collectionTransaction->save();

                    // $this->updateCollection($collection);
                    break;
            }
        });
    }

	public function loanPaymentCollectionTransaction(CollectionTransaction $parentCollectionTransaction, Payment $payment, Loan $loan, Customer $customer, CollectionTransactionType $type, $amortization_schedule_id, $transaction_code, $payment_amount_type)
    {
        DB::transaction(function () use ($parentCollectionTransaction, $payment, $loan, $customer, $type, $amortization_schedule_id, $transaction_code, $payment_amount_type) {

			try {
				$collection = $this->getCollection($customer);
				$amount = $payment->amount;
	
				$collectionTransaction = new CollectionTransaction;
				$collectionTransaction->collection_id = $collection->id;
				$collectionTransaction->source_id = $payment->id;
				$collectionTransaction->source_type = get_class($payment);
				$collectionTransaction->amount = max($amount, 0);
				$collectionTransaction->balance = 0;
				$collectionTransaction->type = $type;
				$collectionTransaction->transaction_code = $transaction_code;
				$collectionTransaction->payment_type = $payment_amount_type;
				$collectionTransaction->due_date_at = $payment->date;
				$collectionTransaction->reference_id = $payment->collection_transaction_id;
				
				$collectionTransaction->collection_group_id = $parentCollectionTransaction->collection_group_id;
				$collectionTransaction->amortization_schedule_id = $amortization_schedule_id;
				$collectionTransaction->loan_id = $loan->id;
				$collectionTransaction->borrower_id = $loan->borrower_id;
				$collectionTransaction->save();
	
				$collection->last_payment = $amount;
				$collection->last_payment_at = now();
				$collection->save();
	
				if (PaymentAmountType::LENDING_LOAN_PRINCIPAL == $payment_amount_type) {
					if ($amount > $parentCollectionTransaction->balance && $amount > 0) {
						$parentCollectionTransaction->balance = 0;
						$parentCollectionTransaction->principal_balance = 0;
					}else{
						$parentCollectionTransaction->balance = $parentCollectionTransaction->balance - $amount;
						$parentCollectionTransaction->principal_balance = $parentCollectionTransaction->principal_balance - $amount;
					}
				}else if (PaymentAmountType::LENDING_LOAN_INTEREST == $payment_amount_type && $parentCollectionTransaction->interest_balance > 0) {
					$parentCollectionTransaction->balance = $parentCollectionTransaction->balance - $amount;
					$parentCollectionTransaction->interest_balance = $parentCollectionTransaction->interest_balance - $amount;
				}else if (PaymentAmountType::LENDING_LOAN_VAT == $payment_amount_type && $parentCollectionTransaction->vat_balance > 0) {
					$parentCollectionTransaction->balance = $parentCollectionTransaction->balance - $amount;
					$parentCollectionTransaction->vat_balance = $parentCollectionTransaction->vat_balance - $amount;
				}
				$parentCollectionTransaction->save();

				$totalPrincipalAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', Payment::class)->where('type', 'payment')->whereNull('deleted_at')->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
				$totalInterestAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', Payment::class)->where('type', 'payment')->whereNull('deleted_at')->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
				$totalVatAmountPaid = CollectionTransaction::where('collection_id', $this->collectionId)->where('source_type', Payment::class)->where('type', 'payment')->whereNull('deleted_at')->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');
										
				if ($totalInterestAmountPaid > $loan->total_interest) {$totalInterestAmountPaid = $loan->total_interest; }
				if ($totalVatAmountPaid > $loan->total_vat) { $totalVatAmountPaid = $loan->total_vat; }

				$loan->balance = $loan->total_amount - ($totalPrincipalAmountPaid + $totalInterestAmountPaid + $totalVatAmountPaid);

				if ($loan->balance <= 0 || $totalPrincipalAmountPaid >= $loan->amount) {
					$loan->state = LoanState::FULLY_PAID;
					$this->completeAmortizationSchedules($loan);
				}
				$loan->save();

				if ($loan->state != LoanState::FULLY_PAID) {
					$upcomingAmortizationSchedules = CollectionTransaction::where('loan_id', $loan->id)
							->where('balance', '>', 0)
							->where('type', 'add')
							->where('source_type', AmortizationSchedule::class)
							->where('source_id', '<>', $parentCollectionTransaction->source_id)
							->orderBy('id', 'asc')->get();
					$totalUpcomingAmortizationSchedules = count($upcomingAmortizationSchedules);
					
					if ($loan->interest_method == 'Diminishing Balance' && $amount > $parentCollectionTransaction->principal_balance && $loan->balance > 0) {
						$totalPrincipalPayment = (Float)CollectionTransaction::where('loan_id', $loan->id)
							->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
							->sum('amount');
							
						$loanPrincipalBalance = $loan->amount - $totalPrincipalPayment;
						
						$newMonthlyPrincipal = 0;
						
						if($totalUpcomingAmortizationSchedules > 0) {
							$newMonthlyPrincipal = $loanPrincipalBalance/count($upcomingAmortizationSchedules);
						}
			
						$runningPrincipalBalance = $loanPrincipalBalance;
						foreach($upcomingAmortizationSchedules as $upcomingAmortizationSchedule) {
							$newInterest = $runningPrincipalBalance * ($loan->interest_rate/100);
							$newVat = $newInterest * ENV('TAX');
			
							$totalPayment = $newMonthlyPrincipal + $newInterest + $newVat;
			
							$runningPrincipalBalance = $runningPrincipalBalance - $newMonthlyPrincipal;
			
							$upcomingAmortizationSchedule->amount = $totalPayment;
							$upcomingAmortizationSchedule->principal_balance = $newMonthlyPrincipal;
							$upcomingAmortizationSchedule->interest_balance = $newInterest;
							$upcomingAmortizationSchedule->vat_balance = $newVat;
							
							$upcomingAmortizationSchedule->balance = $totalPayment;
							$upcomingAmortizationSchedule->save();

							$amortizationSchedule = $upcomingAmortizationSchedule->amortizationSchedule;
							$amortizationSchedule->latest_principal = $newMonthlyPrincipal;
							$amortizationSchedule->latest_interest = $newInterest;
							$amortizationSchedule->latest_vat = $newVat;
							$amortizationSchedule->save();
						}
					}
				}
				
			} catch (\Throwable $th) {
				dd($th);
			}
            
        });
    }

	public function loanPenaltyPaymentCollectionTransaction(Model $model, Customer $customer, CollectionTransactionType $type, $amount = 0, $due_date_at = null, $remarks = '', $transaction_code = null, $amortization_schedule_id = null, $extraData = null){
		DB::transaction(function () use ($model, $customer, $type, $amount, $due_date_at, $remarks, $transaction_code, $amortization_schedule_id, $extraData) {
			$collection = $this->getCollection($customer);
			$amount = $amount <> 0 ? $amount : $model->amount;

			$parentCollectionTransaction = CollectionTransaction::find($model->collection_transaction_id);

			$collectionTransaction = new CollectionTransaction;
			$collectionTransaction->collection_id = $collection->id;
			$collectionTransaction->source_id = $model->id;
			$collectionTransaction->source_type = get_class($model);
			$collectionTransaction->amount = max($amount, 0);
			$collectionTransaction->balance = max($amount, 0);
			$collectionTransaction->type = $type;
			$collectionTransaction->remarks = $remarks;

			$collectionTransaction->loan_id = $parentCollectionTransaction->loan_id;
			$collectionTransaction->borrower_id = $parentCollectionTransaction->borrower_id;
			$collectionTransaction->amortization_schedule_id = $parentCollectionTransaction->amortization_schedule_id;
			$collectionTransaction->collection_group_id = $parentCollectionTransaction->collection_group_id;
			$collectionTransaction->reference_id = $parentCollectionTransaction->id;

			$collectionTransaction->balance = 0;
			$collectionTransaction->transaction_code = $transaction_code;
			$collectionTransaction->payment_type = $model->payment_amount_type ? $model->payment_amount_type : $remarks;
			$collectionTransaction->due_date_at = $model->date;
			$collectionTransaction->amortization_schedule_id = $amortization_schedule_id;
			$collectionTransaction->save();

			// Get all payment made for this collection transaction
			// Update parent collection balance
			$totalAmountPayment = CollectionTransaction::where('reference_id', $parentCollectionTransaction->id)->where('source_type', Payment::class)->where('type', 'payment')->whereNull('deleted_at')->sum('amount');
			$parentCollectionTransaction->balance = max($parentCollectionTransaction->amount - $totalAmountPayment, 0);
			$parentCollectionTransaction->save();

			$collection->last_payment = $amount;
			$collection->last_payment_at = now();
			$collection->save();
		});
	}
	// Todo:: Move other lending transaction here
	public function loanAddcollectionTransaction(Model $model, Customer $customer, CollectionTransactionType $type, $amount = 0, $due_date_at, $remarks = '', Model $transaction = null)
    {
        DB::transaction(function () use ($model, $customer, $type, $amount, $due_date_at, $remarks, $transaction) {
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
                case AmortizationSchedule::class:
                    $collectionTransaction->borrower_id = $model->loan->borrower_id;
                    $collectionTransaction->loan_id = $model->loan->id;
                    $collectionTransaction->amortization_schedule_id = $model->id;
                    $collectionTransaction->balance = (float) $model->interest + $model->vat;
                    $collectionTransaction->amount = (float)  $model->interest + $model->vat;
                    $collectionTransaction->remarks = $remarks;
                    $collectionTransaction->due_date_at = $due_date_at;
					$collectionTransaction->principal_balance = 0;
					$collectionTransaction->interest_balance = $model->interest;
					$collectionTransaction->vat_balance = $model->vat;
					$collectionTransaction->extra_parameter = 'Generated Interest';
					$collectionTransaction->reference_id = $transaction->id;

                    $loan = Loan::find($model->loan->id);

                    if ($loan->loan_number) {
                        $collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
                        $collectionTransaction->collection_group_id = $collectionGroup->id;
                    }

                    $collectionTransaction->save();

                    // $this->updateCollection($collection);
                    break;
				case LoanPenalty::class:
					$collectionTransaction->balance = $amount;
					$collectionTransaction->remarks = $model->description;
					$collectionTransaction->extra_parameter = $model->charge_type;
					$collectionTransaction->payment_type = $model->charge_type;
					$collectionTransaction->borrower_id = $model->loan->borrower_id;
					$collectionTransaction->loan_id = $model->loan->id;
					$collectionTransaction->amortization_schedule_id = $transaction->amortization_schedule_id;
					$collectionTransaction->due_date_at = $due_date_at;
					$collectionTransaction->reference_id = $transaction->id;

					$loan = Loan::find($model->loan->id);

					if ($loan->loan_number) {
						$collectionGroup = CollectionGroup::where('name', $loan->loan_number)->where('customer_id', $loan->borrower->customer->id)->first();
						$collectionTransaction->collection_group_id = $collectionGroup->id;
					}

					$collectionTransaction->save();

					// $this->updateCollection($collection);
					break;
            }
        });
    }

	public function adjustLoanCollectionTransactionDueDate(CollectionTransaction $collectionTransaction) {
		// Get all upcoming due except the current transaction
		$upcomingCollectionTransactions = CollectionTransaction::with('amortizationSchedule')
				->where('collection_transactions.source_type', 'App\\Models\\AmortizationSchedule')
				->where('collection_transactions.type', 'add')
				->where('collection_transactions.balance', '>', 0)
				->where('collection_transactions.principal_balance', '>', 0)
				->where('collection_transactions.loan_id', $collectionTransaction->loan_id)
				->where('collection_transactions.id', '<>', $collectionTransaction->id)
				->orderBy('collection_transactions.due_date_at', 'asc')
				->get();

		foreach($upcomingCollectionTransactions as $upcomingCollectionTransaction) {
			$newDueDateAt = $this->getNewDueDate($upcomingCollectionTransaction, $upcomingCollectionTransaction->due_date_at);
			$upcomingCollectionTransaction->due_date_at = $newDueDateAt;
			$upcomingCollectionTransaction->original_due_date_at = $newDueDateAt;
			$upcomingCollectionTransaction->save();
		}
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
            ->where('collection_transactions.collection_id', $collection->id)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereNull('deleted_at')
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

	public function completeAmortizationSchedules(Loan $loan)
    {
		$partiallyPaidCollectionTransactions = CollectionTransaction::select('collection_transactions.*')
			->selectRaw('SUM(payment.amount) as paid')
			->where('collection_transactions.loan_id', $loan->id)
			->leftJoin('collection_transactions as payment', function ($leftJoin) {
				$leftJoin->on('payment.reference_id', 'collection_transactions.id')
					->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
						$leftJoin->on('cancelled.source_id', 'payment.source_id')
							->where('cancelled.source_type', Payment::class)
							->where('payment.type', CollectionTransactionType::CANCEL);
					})
					->where('payment.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
					->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
					->where('payment.source_type', Payment::class)
					->whereNull('cancelled.id');
			})
			->where('collection_transactions.source_type', AmortizationSchedule::class)
			->where('collection_transactions.type', CollectionTransactionType::ADD)
			->groupBy(
				'collection_transactions.id',
				'collection_transactions.collection_id',
				'collection_transactions.collection_group_id',
				'collection_transactions.borrower_id',
				'collection_transactions.loan_id',
				'collection_transactions.amortization_schedule_id',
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
				'collection_transactions.deleted_at',
			)
			->havingRaw('collection_transactions.amount > balance AND collection_transactions.balance != 0')
			->get();

		foreach ($partiallyPaidCollectionTransactions as $partiallyPaidCollectionTransaction) {
			$partiallyPaidCollectionTransaction->balance = 0;
			$partiallyPaidCollectionTransaction->save();
		}

		$unpaidCollectionTransactions = CollectionTransaction::where('loan_id', $loan->id)
			->where('source_type', AmortizationSchedule::class)
			->whereRaw('amount = balance')
			->get();

		foreach ($unpaidCollectionTransactions as $unpaidCollectionTransaction) {
			$unpaidCollectionTransaction->type = CollectionTransactionType::CANCEL;
			$unpaidCollectionTransaction->save();
		}
    }
}
