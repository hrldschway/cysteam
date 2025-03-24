<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use App\Models\LoanPenalty;
use Livewire\Component;
use App\Models\CollectionTransaction;
use App\Enums\PaymentAmountType;
use App\Models\Payment;

class LoanStatistics extends Component
{
    public $loan;

    public function mount($loanId)
    {
        $this->loan = Loan::find($loanId);
    }

    public function getTotalPrincipalPayment(int $loanId)
    {
      $loan = Loan::find($loanId);
      $totalPrincipalPayment = $loan->collectionTransactions()
        ->where('source_type', Payment::class)
        ->where('type', 'payment')
        ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
        ->sum('amount');
    
      return $totalPrincipalPayment ? $totalPrincipalPayment : 0;
    }

    public function render()
    {
		$totalAmountPayable = (float)CollectionTransaction::where('loan_id', $this->loan->id)->where('type', 'add')->sum('amount');
		$totalAmountPayment = (float)CollectionTransaction::where('loan_id', $this->loan->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->sum('amount');
		$totalPrincipalAmountPaid = (float)CollectionTransaction::where('loan_id', $this->loan->id)
			->where('source_type', 'App\Models\Payment')
			->where('type', 'payment')
			->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
			->sum('amount');
		$totalInterestAmountPaid = (float)CollectionTransaction::where('loan_id', $this->loan->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
		$totalVatAmountPaid = (float)CollectionTransaction::where('loan_id', $this->loan->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');
		$totalPenaltyAmountPaid = (float)CollectionTransaction::where('loan_id', $this->loan->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')
		->where(function ($query) {
			$query->where('payment_type', PaymentAmountType::PENALTY)
				->orWhere('payment_type', PaymentAmountType::PENALTY_VAT);
		})
		->sum('amount');

        $nextDueDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->where('balance', '!=', 0)->where('due_date_at', '>=', Date('Y-m-d'))
            ->take(1)->first()->due_date_at ?? null;

        $maturityDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->max('due_date_at') ?? null;

        $loanPenalty = LoanPenalty::where('loan_id', $this->loan->id)
            ->where('is_submitted', 1)->sum('amount');

        return view('livewire.loans.loan-statistics',
            compact(
                'nextDueDate',
                'maturityDate',
                'loanPenalty',
				'totalAmountPayable',
				'totalAmountPayment',
                'totalPrincipalAmountPaid',
                'totalInterestAmountPaid',
				'totalVatAmountPaid',
				'totalPenaltyAmountPaid'
            )
        );
    }
}
