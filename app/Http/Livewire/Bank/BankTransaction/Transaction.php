<?php

namespace App\Http\Livewire\Bank\BankTransaction;

use App\Models\Bank;
use App\Models\BankTransaction;
use Illuminate\Support\Arr;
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
    
    public function mount($bankId)
    {
        $this->bank = Bank::find($bankId);
    }

    public function getListeners()
    {
        return [
            'refreshBankTransaction' => '$refresh', 
            'deleteTransaction'
        ];
    }

    public function confirmDeleteTransaction(BankTransaction $bankTransaction)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Delete Bank Transaction?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteTransaction',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['bankTransaction' => $bankTransaction->id]
        ]);
    }

    public function deleteTransaction($data)
    {
        if ($bankTransaction = BankTransaction::find(Arr::get($data, 'data.bankTransaction'))) {
            $bankTransaction->delete();

            $this->emitTo('bank.details', 'deleteTransaction');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The bank transaction has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $bankTransactions = $this->bank->bankTransactions()->searchBankTransactions($this->search)
            ->orderByDesc('bank_date')->paginate(5);

        return view('livewire.bank.bank-transaction.transaction', compact('bankTransactions'));
    }
}
