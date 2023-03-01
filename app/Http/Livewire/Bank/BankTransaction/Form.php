<?php

namespace App\Http\Livewire\Bank\BankTransaction;

use App\Models\Bank;
use App\Models\BankTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $bank;

    public $bankTransaction;
    
    public function rules()
    {
        return [
            'bankTransaction.description' => ['bail', 'required'],
            'bankTransaction.amount' => ['bail', 'required', 'numeric'],
			'bankTransaction.type' => ['bail', 'required', 'in:debit,credit'],
			'bankTransaction.bank_date' => ['bail', 'required', 'date'],
			'bankTransaction.remarks' => ['bail', 'nullable'],
        ];
    }

    public function mount($bankId, $bankTransactionId = null)
    {
        $this->bank = Bank::find($bankId);
        $this->bankTransaction = BankTransaction::findOrNew($bankTransactionId);
    }

    public function addTransaction()
    {
        $this->validate();

        $this->bankTransaction->bank_id = $this->bank->id;
        $this->bankTransaction->user_id = auth()->user()->id;
        $this->bankTransaction->save();

        $this->emitTo('bank.bank-transaction.transaction', 'refreshBankTransaction');
        $this->emitTo('bank.details', 'refreshBankTransaction');
        $this->dispatchBrowserEvent('reset-transaction-form');
        $this->reset('bankTransaction');
        $this->emit('closeModal');
        
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Bank transaction has been created.',
        ]);
    }

    public function render()
    {
        return view('livewire.bank.bank-transaction.form');
    }
}
