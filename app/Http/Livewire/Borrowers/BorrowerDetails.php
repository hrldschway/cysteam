<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\LoanState;
use App\Models\BankTransaction;
use App\Models\Borrower;
use App\Models\CollectionTransaction;
use App\Models\Comment;
use App\Models\LoanPenalty;
use App\Models\SavingsAccounts;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class BorrowerDetails extends Component
{
    use LivewireAlert;

    public $borrower;

    public function mount($borrowerId)
    {
        $this->borrower = Borrower::find($borrowerId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function render()
    {
        $totalPrincipalAmount = $this->borrower->loans()->where('state', '!=', LoanState::CANCELLED)
            ->where('state', '!=', LoanState::REJECTED)->sum('amount');

        $totalInterestAmount = $this->borrower->loans()->where('state', '!=', LoanState::CANCELLED)
            ->where('state', '!=', LoanState::REJECTED)->sum('total_interest');

        $totalLoanPenaltiesAmount = CollectionTransaction::
            where('borrower_id', $this->borrower->id)
            ->whereHas('loan', function ($query) {
                $query->where('state', '!=', LoanState::CANCELLED);
            })->where('source_type', LoanPenalty::class)->sum('amount');

        $borrowerBankTransactionsCount = BankTransaction::whereHas('bank', function ($query) {
            $query->where('borrower_id', $this->borrower->id);
        })->count();

        $borrowerComments = Comment::where('commentable_type', Borrower::class)
            ->where('commentable_id', $this->borrower->id)->count();

        $totalSavings = SavingsAccounts::where('customer_id', $this->borrower->customer->id)
            ->sum('current_balance');

        return view('livewire.borrowers.borrower-details', 
            compact(
                'totalPrincipalAmount',
                'totalInterestAmount',
                'totalLoanPenaltiesAmount',
                'borrowerBankTransactionsCount',
                'borrowerComments',
                'totalSavings'
            ));
    }
}
