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

    public $penaltySubmitted;

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    protected function getListeners()
    {
        return [
            'refresh',
            'deletePenalty'
        ];
    }
    
    public function refresh()
    {
        $refresh;
    }

    public function confirmDeletePenalty(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Remove Penalty?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePenalty',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function submitPenalty($loanPenaltyId)
    {
        $statusMessage = 'Loan penalty was submitted to collection';

        $loanPenalty = LoanPenalty::find($loanPenaltyId);
        $loanPenalty->is_submitted = 1;
        $loanPenalty->save();

        $this->collectionTransaction($loanPenalty, $loanPenalty->loan->borrower->customer, CollectionTransactionType::ADD(), $loanPenalty->amount);
        
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function submit($loanPenaltyId)
    {
        $this->dispatchBrowserEvent('swal:submit', ['loanPenaltyId' => $loanPenaltyId]);
    }

    public function deletePenalty($data)
    {
        if ($loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'))) {
            $loanPenalty->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Penalty has been removed.',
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
