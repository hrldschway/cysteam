<?php

namespace App\Http\Livewire\Bank\BankTransaction;

use App\Models\Bank;
use App\Models\BankTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;
    use LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $bank;

    public $search;
	
	protected $listeners = ['refreshBankTransaction' => '$refresh'];
    
    public function mount($bankId)
    {
        $this->bank = Bank::find($bankId);
    }

    public function render()
    {
        $bankTransactions = $this->bank->bankTransactions()->searchBankTransactions($this->search)
            ->orderByDesc('bank_date')->paginate(5);

        return view('livewire.bank.bank-transaction.transaction', compact('bankTransactions'));
    }
}
