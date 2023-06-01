<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use App\Models\LoanPenalty;
use Livewire\Component;

class LoanStatistics extends Component
{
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

        $loanPenalty = LoanPenalty::where('loan_id', $this->loan->id)
            ->where('is_submitted', 1)->sum('amount');

        return view('livewire.loans.loan-statistics',
            compact(
                'nextDueDate',
                'maturityDate',
                'loanPenalty',
            )
        );
    }
}
