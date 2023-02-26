<?php

namespace App\Http\Livewire;

use App\Models\BankTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class BankTransactionLivewire extends Component
{
	use WithPagination;

    public $type;
    public $description;
    public $amount;
	public $bank_date;
	public $showForm = true;
	public $search = '';
	public $searchLoading = false;
	protected $bankTransactions;
	protected $balance = 0;
	
	protected $listeners = ['transactionAdded' => '$refresh'];

	public function search()
	{
		$this->searchLoading = true;
		$this->resetPage();
		$this->dispatchBrowserEvent('bank-transactions-searched');

		$this->validate([
			'search' => 'required|min:3',
		]);

		$this->bankTransactions = BankTransaction::where('description', 'like', '%' . $this->search . '%')
			->orWhere('type', 'like', '%' . $this->search . '%')
			->orWhere('amount', 'like', '%' . $this->search . '%')
			->orWhere('bank_date', 'like', '%' . $this->search . '%')
			->orderByDesc('bank_date')
			->paginate(15);

		$this->searchLoading = false;
	}

    public function render()
    {
        $this->bankTransactions = BankTransaction::where(function($query) {
            $query->Where('description', 'like', '%' . $this->search . '%');
        })->orderBy('bank_date', 'desc')->paginate(15);

		$bankTransactions = BankTransaction::all();
		$creditTransactions = collect($bankTransactions)->where('type', 'credit');
        $debitTransactions = collect($bankTransactions)->where('type', 'debit');
        $creditTotal = $creditTransactions->sum('amount');
        $debitTotal = $debitTransactions->sum('amount');
        $this->balance = $debitTotal - $creditTotal;


        return view('livewire.bank-transaction-livewire', [
			'bankTransactions' => $this->bankTransactions,
			'balance' => $this->balance
		]);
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
