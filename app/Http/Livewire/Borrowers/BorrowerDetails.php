<?php

namespace App\Http\Livewire\Borrowers;

use App\Models\BankTransaction;
use App\Models\Borrower;
use App\Models\CollectionTransaction;
use App\Models\Comment;
use App\Models\LoanPenalty;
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
        $totalLoanPenaltiesAmount = CollectionTransaction::
            where('borrower_id', $this->borrower->id)
                ->where('source_type', LoanPenalty::class)->sum('amount');

        $borrowerBankTransactionsCount = BankTransaction::whereHas('bank', function ($query) {
            $query->where('borrower_id', $this->borrower->id);
        })->count();

        $borrowerComments = Comment::where('commentable_type', Borrower::class)
            ->where('commentable_id', $this->borrower->id)->count();

        return view('livewire.borrowers.borrower-details', 
            compact(
                'totalLoanPenaltiesAmount',
                'borrowerBankTransactionsCount',
                'borrowerComments'
            ));
    }
}
