<?php

namespace App\Http\Livewire\Bank;

use App\Models\Bank;
use App\Models\BankTransaction;
use Livewire\Component;

class Details extends Component
{
    public $bank;
    public $displayPinNumber = false;

    public function mount($bankId)
    {
        $this->bank = Bank::find($bankId);
    }

    public function getListeners()
    {
        return [
            'refreshBankTransaction' => '$refresh', 
            'deleteTransaction' => '$refresh'
        ];
    }

    public function showPinNumber()
    {
        $this->displayPinNumber = !$this->displayPinNumber;
    }

    public function render()
    {
		$bankTransactions = $this->bank->bankTransactions()->get();
		$creditTransactions = collect($bankTransactions)->where('type', 'credit');
        $debitTransactions = collect($bankTransactions)->where('type', 'debit');
        $creditTotal = $creditTransactions->sum('amount');
        $debitTotal = $debitTransactions->sum('amount');
        $balance = $creditTotal - $debitTotal;

        return view('livewire.bank.details', compact('balance'));
    }
}
