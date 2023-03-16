<?php

namespace App\Http\Livewire\Loans;

use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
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

        $runningBalance = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('source_type', '!=', Payment::class)
                ->where('balance', '>', 0)->sum('balance');

        $loanPenalty = LoanPenalty::where('loan_id', $this->loan->id)->sum('amount');

        $principalTotalPaid = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
        $principalAmount = Loan::where('id', $this->loan->id)->sum('amount');

        $principalAmountBalance = $principalAmount - $principalTotalPaid;
        
        $vatTotalPaid = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');
        $vatAmount = Loan::where('id', $this->loan->id)->sum('total_vat');

        $vatAmountBalance = $vatAmount - $vatTotalPaid;

        $interestAmountPaid = CollectionTransaction::where('loan_id', $this->loan->id)
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
        $interestAmount = Loan::where('id', $this->loan->id)->sum('total_interest');

        $interestAmountBalance = $interestAmount - $interestAmountPaid;

        return view('livewire.loans.loan-statistics', 
            compact(
                'principalAmountBalance', 'interestAmountBalance', 
                'vatAmountBalance', 'nextDueDate', 'maturityDate',
                'runningBalance', 'loanPenalty'
            ));
    }
}
