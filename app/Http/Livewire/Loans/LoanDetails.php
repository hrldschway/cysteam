<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanDetails extends Component
{
    use LivewireAlert;

    public $loanId;

    protected function getListeners()
    {
        return [
            'deleteLoan',
            'saveLoan'
        ];
    }

    protected function getLoan()
    {
        return Loan::find($this->loanId);
    }

    public function editLoan()
    {
        $this->alert('warning', 'Enter Loan Amount', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'saveLoan',
            'input' => 'text',
            'inputValue' => object_get($this->getLoan(), 'amount', null),
            'inputValidator' => '(value) => new Promise((resolve) => ' .
                '  resolve(' .
                '    /^[+]?([.]\d+|\d+[.]?\d*)$/.test(value) ?' .
                '    undefined : "Enter a valid amount."' .
                '  )' .
                ')',
            'allowOutsideClick' => false,
            'timer' => null
        ]);
    }

    public function saveLoan($data)
    {
        $loan = $this->getLoan();
        $loan->amount = Arr::get($data, 'value');
        $loan->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Loan has been updated.',
        ]);
    }

    public function confirmDeleteLoan()
    {
        $this->alert('warning', 'Remove Loan', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Deleting the loan will also remove its borrower application. Continue?',
            'confirmButtonText' => 'Remove',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteLoan',
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function deleteLoan()
    {
        $loan = $this->getLoan();
        $borrowerId = $loan->borrower_id;
        $loan->delete();
        session()->flash('status', 'Loan has been deleted.');
        return redirect()->route('borrowers.show', $borrowerId);
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = $this->getLoan();
        return view('livewire.loans.loan-details', compact('loan'));
    }
}
