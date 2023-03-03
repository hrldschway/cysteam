<?php

namespace App\Http\Livewire\Bank\BankTransaction;

use App\Models\Bank;
use App\Models\BankTransaction;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $bank;

    public $bankTransaction;

    public $bankTransactionId;

    public function rules()
    {
        return [
            'bankTransaction.description' => ['bail', 'required'],
            'bankTransaction.amount' => ['bail', 'required', 'numeric'],
            'bankTransaction.type' => ['bail', 'required', 'in:debit,credit'],
            'bankTransaction.bank_date' => ['required'],
            'bankTransaction.remarks' => ['bail', 'nullable'],
        ];
    }

    public function updatedBankTransactionBankDate($value)
    {
        $this->bankTransaction->bank_date = Carbon::parse($value)
            ->setTimezone('Asia/Manila')->format('Y-m-d');
    }

    public function mount($bankId, $bankTransactionId = null)
    {
        $this->bank = Bank::find($bankId);
        $this->bankTransactionId = $bankTransactionId;
        $this->bankTransaction = BankTransaction::findOrNew($bankTransactionId);
        $this->bankTransaction->bank_date = $this->bankTransaction->bank_date ? 
            Carbon::parse($this->bankTransaction->bank_date)->format('m/d/Y') : null;
    }

    public function saveTransaction()
    {
        $this->validate();

        if ($this->bankTransactionId) {
            $statusMessage = 'Bank transaction has been updated.';
        } else {
            $statusMessage = 'Bank transaction has been created.';
        }

        $this->bankTransaction->bank_id = $this->bank->id;
        $this->bankTransaction->user_id = auth()->user()->id;
        $this->bankTransaction->bank_date = Carbon::parse($this->bankTransaction->bank_date)->format('Y-m-d');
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
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.bank.bank-transaction.form');
    }
}
