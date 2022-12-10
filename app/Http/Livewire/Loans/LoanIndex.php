<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanIndex extends Component
{
    use LivewireAlert;

    public $borrowerId;

    protected function getLoans()
    {
        $loans = Loan::where('borrower_id', $this->borrowerId);
        return $loans->paginate();
    }

    protected function getListeners()
    {
        return [
            'saveLoan'
        ];
    }

    public function createLoan()
    {
        $this->alert('warning', 'Enter Loan Amount', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'confirmButtonText' => 'Submit',
            'onConfirmed' => 'saveLoan',
            'input' => 'text',
            'inputLabel' => 'Amount',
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
        $loan = new Loan([
            'borrower_id' => $this->borrowerId,
            'amount' => Arr::get($data, 'value')
        ]);
        $loan->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Loan has been created.',
        ]);
    }

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }

    public function render()
    {
        $loans = $this->getLoans();
        return view('livewire.loans.loan-index', compact('loans'));
    }
}
