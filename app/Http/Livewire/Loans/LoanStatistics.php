<?php

namespace App\Http\Livewire\Loans;

use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Traits\AmortizationScheduleTrait;
use Livewire\Component;

class LoanStatistics extends Component
{
    use AmortizationScheduleTrait;

    public $loan;

    public function mount($loanId)
    {
        $this->loan = Loan::find($loanId);
    }

    public function render()
    {
        $nextDueDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->where('balance', '!=', 0)->where('due_date_at', '>=', Date('Y-m-d'))
            ->take(1)->first()->due_date_at ?? null;

        $maturityDate = $this->loan->collectionTransactions()->where('source_type', '!=', LoanPenalty::class)
            ->max('due_date_at') ?? null;

        $loanPaymentAmount = $this->loan->total_paid_amount;

        $runningBalance = $this->loan->running_balance;

        $loanPenalty = LoanPenalty::where('loan_id', $this->loan->id)->sum('amount');

        $principalAmountBalance = $this->loan->principal_balance_amount;

        $vatTotalPaid = $this->loan->paid_vat_amount;

        $vatAmount = $this->loan->total_vat;

        $vatAmountBalance = $this->loan->vat_balance_amount;

        $interestAmount = Loan::where('id', $this->loan->id)->sum('total_interest');

        $interestAmountBalance = $this->loan->interest_balance_amount;

        $collectionTransactions = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('source_type', AmortizationSchedule::class)
            ->whereHas('payments')->get();

        $payments = $this->getAmortizationPayments($this->loan->id);

        $overDuePayments = $this->getOverduePayments($this->loan);

        return view('livewire.loans.loan-statistics',
            compact(
                'principalAmountBalance',
                'interestAmountBalance',
                'vatAmountBalance',
                'nextDueDate',
                'maturityDate',
                'runningBalance',
                'loanPenalty',
                'collectionTransactions',
                'payments',
                'overDuePayments'
            )
        );
    }
}
