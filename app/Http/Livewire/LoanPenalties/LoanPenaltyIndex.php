<?php

namespace App\Http\Livewire\LoanPenalties;

use App\Enums\CollectionTransactionType;
use App\Traits\CollectionTrait;
use App\Models\Loan;
use App\Models\LoanPenalty;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class LoanPenaltyIndex extends Component
{
    use LivewireAlert;
    use WithPagination;
    use CollectionTrait;

    public $isModal = false;

    public $loanId;

    public $penaltySubmitted = false;

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    protected function getListeners()
    {
        return [
            'refresh',
            'deleteCollateral'
        ];
    }public function refresh()
    {
        $refresh;
    }

    public function confirmDeletePenalty(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Remove Collateral?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCollateral',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function submitPenalty(LoanPenalty $loanPenalty)
    {
        $statusMessage = 'Loan penalty was submitted to collection';
        $loan = Loan::find($this->loanId);

        $loanPenaltyTotalAmount = $loan->loanPenalties->sum('amount');

        $this->collectionTransaction($loanPenalty, $loan->borrower->customer, CollectionTransactionType::ADD(), $loanPenaltyTotalAmount);
        
        $this->penaltySubmitted = true;
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function submit()
    {
        $this->dispatchBrowserEvent('swal:submit');
    }

    public function deleteCollateral($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $loanPenalty->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The collateral has been removed.',
            ]);
        }
    }

    public function render()
    {
        $loan = Loan::find($this->loanId);

        $loanPenalties = LoanPenalty::where('loan_id', $this->loanId)->latest()->paginate();

        return view('livewire.loan-penalties.loan-penalty-index', compact('loanPenalties', 'loan'));
    }
}
