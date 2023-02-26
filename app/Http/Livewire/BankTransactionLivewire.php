<?php

namespace App\Http\Livewire;

use App\Models\BankTransaction;
use Livewire\Component;

class BankTransactionLivewire extends Component
{
    public $type;
    public $description;
    public $amount;
	public $bank_date;
	public $showForm = true;
	
	protected $listeners = ['transactionAdded' => '$refresh'];

    public function render()
    {
        $bankTransactions = BankTransaction::all()->sortByDesc('created_at');

		$creditTransactions = collect($bankTransactions)->where('type', 'credit');
        $debitTransactions = collect($bankTransactions)->where('type', 'debit');
        $creditTotal = $creditTransactions->sum('amount');
        $debitTotal = $debitTransactions->sum('amount');
        $balance = $debitTotal - $creditTotal;


        return view('livewire.bank-transaction-livewire', compact('bankTransactions', 'balance'));
    }

    public function addTransaction()
    {
        $this->validate([
            'description' => 'required',
            'amount' => 'required|numeric',
			'type' => 'required|in:debit,credit',
			'bank_date' => 'required|date_format:Y-m-d',
        ]);

        BankTransaction::create([
			'bank_id' => 1, // hardcoded. for development purposes only.
			'user_id' => auth()->user()->id,
            'description' => $this->description,
            'amount' => $this->amount,
			'type' => $this->type,
			'bank_date' => $this->bank_date,
        ]);

		$this->dispatchBrowserEvent('transactionAdded');
        $this->showForm = false;
        $this->reset(['description', 'amount', 'type', 'bank_date']);
    }
}
