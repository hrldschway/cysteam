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
            'deletePenalty',
            'submitPenalty'
        ];
    }
    
    public function refresh()
    {
        $refresh;
    }

    public function submitPenalty($data)
    {
        $statusMessage = 'Loan penalty was submitted to collection';

        $loanPenalty = LoanPenalty::find(Arr::get($data, 'data.loanPenalty'));
        $loanPenalty->is_submitted = 1;
        $loanPenalty->save();

		$this->loanAddcollectionTransaction(
			$loanPenalty,
			$loanPenalty->loan->borrower->customer,
			CollectionTransactionType::ADD(),
			$loanPenalty->amount,
			$loanPenalty->created_at->format('Y-m-d'),
			$loanPenalty->description
		);

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function submit(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', 'Submit Charge?', [
            'text' => 'Once you submit, you won\'t be able to revert this!',
            'showConfirmButton' => true,
            'showCancelButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'submitPenalty',
            'reverseButtons' => true,
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
    }

    public function confirmDeletePenalty(LoanPenalty $loanPenalty)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Remove Charge?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePenalty',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['loanPenalty' => $loanPenalty->id]
        ]);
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

        $loanPenalties = LoanPenalty::where('loan_id', $this->loanId)
            ->where('is_canceled', false)    
            ->latest()
            ->paginate();

        return view('livewire.loan-penalties.loan-penalty-index', compact('loanPenalties', 'loan'));
    }
}
