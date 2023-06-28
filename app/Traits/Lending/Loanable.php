<?php

namespace App\Traits\Lending;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use App\Enums\LoanState;

trait Loanable
{
    public function completeAmortizationSchedules(Loan $loan)
    {
        if ($loan->balance == 0) {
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

	public function checkLoanState($loan, $collectionTransaction, $parentCollectionTransaction, $principalAmount) {
		$collectionTransaction->borrower_id = $parentCollectionTransaction->borrower_id;
		$collectionTransaction->loan_id = $parentCollectionTransaction->loan_id;
		
		// $loanAmount = 0;
		// switch ($collectionTransaction->payment_type) {
		// 	case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
		// 		$loanAmount = (float) Loan::select('amount')
		// 			->where('id', $collectionTransaction->loan_id)
		// 			->pluck('amount')
		// 			->first();
		// 		break;
		// 	case PaymentAmountType::LENDING_LOAN_INTEREST:
		// 		$loanAmount = (float) AmortizationSchedule::selectRaw(
		// 			'SUM(amortization_schedules.interest) AS interest'
		// 		)
		// 			->where('amortization_schedules.loan_id', $collectionTransaction->loan_id)
		// 			->pluck('interest')
		// 			->first();
		// 		break;
		// 	case PaymentAmountType::LENDING_LOAN_VAT:
		// 		$loanAmount = AmortizationSchedule::selectRaw(
		// 			'SUM(amortization_schedules.vat) AS vat'
		// 		)
		// 			->where('amortization_schedules.loan_id', $collectionTransaction->loan_id)
		// 			->pluck('vat')
		// 			->first();
		// 		break;
		// }

		// $paidAmount = CollectionTransaction::selectRaw('COALESCE(SUM(amount), 0) AS paid_amount')
		// 	->where('loan_id', $collectionTransaction->loan_id)
		// 	->where('payment_type', $collectionTransaction->payment_type)
		// 	->where('source_type', Payment::class)
		// 	->where('type', CollectionTransactionType::PAYMENT)
		// 	->where('due_date_at', '<=', $collectionTransaction->due_date_at)
		// 	->pluck('paid_amount')
		// 	->first();

		// // Todo: column to drop
		// $collectionTransaction->loan_balance = ($loanAmount - ($paidAmount + $amount));
		
		
		$collectionTransaction->principal_balance = $principalAmount;
		$collectionTransaction->save();

		$loan->balance = $loan->amount - $principalAmount;
		$loan->save();

		if ($loan->interest_method == 'Diminishing Balance' && $principalAmount > $collectionTransaction->amortizationSchedule->principal_amount && $loan->balance > 0) {
			$upcomingAmortizationSchedules = CollectionTransaction::where('loan_id', $this->loan->id)
				->where('balance', '>', 0)
				->where('type', 'add')
				->where('source_id', '<>', $this->collectionTransaction->source_id)
				->orderBy('id', 'asc')->get();

			$totalPrincipalPayment = (Float)CollectionTransaction::where('loan_id', $this->loan->id)
				->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
				->sum('amount');
				
			$loanPrincipalBalance = $loan->amount - $totalPrincipalPayment;
			$newMonthlyPrincipal = $loanPrincipalBalance/count($upcomingAmortizationSchedules);

			$runningPrincipalBalance = $loanPrincipalBalance;
			foreach($upcomingAmortizationSchedules as $upcomingAmortizationSchedule) {				
				$newInterest = $runningPrincipalBalance * ($this->loan->interest_rate/100);
				$newVat = $newInterest * ENV('TAX');

				$totalPayment = $newMonthlyPrincipal + $newInterest + $newVat;

				$runningPrincipalBalance = $runningPrincipalBalance - $newMonthlyPrincipal;

				$upcomingAmortizationSchedule->amount = $totalPayment;
				$upcomingAmortizationSchedule->principal_balance = $newMonthlyPrincipal;
				$upcomingAmortizationSchedule->interest_balance = $newInterest;
				$upcomingAmortizationSchedule->vat_balance = $newVat;
				$upcomingAmortizationSchedule->balance = $totalPayment;
				$upcomingAmortizationSchedule->save();
			}
			
		}

		if ($loan->balance <= 0) {
			$this->completeAmortizationSchedules($loan);
			$loan->state = LoanState::FULLY_PAID;
			$loan->save();
		}

	}
}
