<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\BankType;
use App\Models\BankTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class BorrowerBankTransactions extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $borrowerId;

    public $selectedBankType = 'All';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedBankType' => ['except' => 'All']
    ];

    public function mount($borrowerId)
    {
        $this->borrowerId = $borrowerId;
    }

    public function render()
    {
        $borrowerBankTransactions = BankTransaction::searchBankTransactions($this->search)
            ->whereHas('bank', function ($query) {
                $query->where('borrower_id', $this->borrowerId);
                $query->when($this->selectedBankType != 'All', function ($query) {
                    $query->where('name', $this->selectedBankType);
                });
            })->latest()->paginate();
        
        $bankTypes = BankType::getValues();

        return view('livewire.borrowers.borrower-bank-transactions', compact('borrowerBankTransactions', 'bankTypes'));
    }
}
