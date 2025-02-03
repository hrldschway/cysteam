<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class LoanNumberForm extends ModalComponent
{
    use LivewireAlert;

    public $loan;

    protected function rules()
    {
        return [
            'loan.loan_number' => ['bail', 'required', 
                Rule::unique('loans', 'loan_number')->ignore($this->loan->id)]
        ];
    }

    public function mount($loanId)
    {
        $this->loan = Loan::find($loanId);
    }

    public function save()
    {
        $this->validate();

        $this->loan->save();

        $this->closeModal();
        $this->emitTo('loans.loan-details', 'refresh');
        $this->emitTo('borrower-application.details', 'refresh');
        $this->alert('success', 'The loan number was successfully updated!', [
            'position' => 'bottom-start',
            'timer' => 3000,
            'toast' => true
        ]);
    }

    public function render()
    {
        return view('livewire.loans.loan-number-form');
    }
}
