<?php

namespace App\Http\Livewire\LoanPromissoryNote;

use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Models\LoanPromissoryNote;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $pageName = 'promissoryNotePage';

    public $loan;
    public LoanPromissoryNote $loanPromissoryNote;
    public $loanPromissoryNoteTerms;

    protected function rules()
    {
        return [
            'loanPromissoryNoteTerms' => ['bail', 'required']
        ];
    }

    protected function messages()
    {
        return [
            'loanPromissoryNoteTerms.required' => 'Fill out the terms & conditions.'
        ];
    }

    public function getListeners()
    {
        return [
            'refreshLoan' => '$refresh',
            'removePromissoryNote'
        ];
    }

    public function mount($loanId, $loanPromissoryNoteId = null)
    {
        $this->loan = Loan::find($loanId);
        $this->loanPromissoryNote = LoanPromissoryNote::findOrNew($loanPromissoryNoteId);
    }

    public function savePromissoryNote()
    {
        $this->validate();
        
        $statusMessage = 'Terms and Conditions has been created.';

        $this->loanPromissoryNote->loan_id = $this->loan->id;
        $this->loanPromissoryNote->message = $this->loanPromissoryNoteTerms;
        $this->loanPromissoryNote->save();

        $this->emitTo('loans.loan-details', 'refreshLoan');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

        return redirect()->route('loans.show', [$this->loan->id, 'loanTabDisplay' => 'promissory-note']);
    }

    public function confirmRemovePromissoryNote(LoanPromissoryNote $loanPromissoryNote)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Remove Promissory Note?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'removePromissoryNote',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['loanPromissoryNote' => $loanPromissoryNote->id]
        ]);
    }

    public function removePromissoryNote($data)
    {
        if ($loanPromissoryNote = LoanPromissoryNote::find(Arr::get($data, 'data.loanPromissoryNote'))) {
            $loanPromissoryNote->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The Promissory Note terms & conditions has been removed.',
            ]);
        }

        return redirect()->route('loans.show', [$this->loan->id, 'loanTabDisplay' => 'promissory-note']);
    }
    
    public function render()
    {
        return view('livewire.loan-promissory-note.index');
    }
}
