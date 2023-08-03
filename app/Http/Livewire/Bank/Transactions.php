<?php

namespace App\Http\Livewire\Bank;

use App\Enums\BankType;
use App\Models\BankTransaction;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Transactions extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedBank' => ['except' => 'All'],
    ];

    public $search;
    public $selectedBank = 'All';

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function render()
    {
        $bankTransactions = BankTransaction::searchBankTransactions($this->search)
            ->when($this->selectedBank != 'All', function ($query) {
                $query->where('bank_id', $this->selectedBank);
            })->orderByDesc('id')->paginate();

        $bankTypes = BankType::getValues();

        return view('livewire.bank.transactions', 
            compact('bankTransactions', 'bankTypes'));
    }
}
