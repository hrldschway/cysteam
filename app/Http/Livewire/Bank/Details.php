<?php

namespace App\Http\Livewire\Bank;

use App\Models\Bank;
use App\Models\BankTransaction;
use Livewire\Component;

class Details extends Component
{
    public $bank;
    public $displayPinNumber = false;
	
	protected $listeners = ['refreshBankTransaction' => '$refresh'];

    public function mount($bankId)
    {
        $this->bank = Bank::find($bankId);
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
        $balance = $debitTotal - $creditTotal;

        return view('livewire.bank.details', compact('balance'));
    }
}
