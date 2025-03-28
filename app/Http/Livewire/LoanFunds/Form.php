<?php

namespace App\Http\Livewire\LoanFunds;

use App\Models\LoanFund;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $loanFund;

    protected function rules()
    {
        return [
            'loanFund.name' => ['bail', 'nullable'],
            'loanFund.total_amount' => ['bail', 'required', 'numeric', 'gt:0']
        ];
    }

    public function mount($loanFundId = null)
    {
        $this->loanFund = LoanFund::findOrNew($loanFundId);
        if (!$this->loanFund->id) {
            $this->loanFund->total_amount = 0;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->loanFund->id ?
        'The loan fund was successfully updated.' :
        'The loan fund was successfully created.';

        $this->loanFund->available_amount = $this->loanFund->total_amount;
        $this->loanFund->user_id = auth()->user()->id;
        $this->loanFund->save();

        $this->closeModal();
        $this->emitTo('loan-funds.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.loan-funds.form');
    }
}
