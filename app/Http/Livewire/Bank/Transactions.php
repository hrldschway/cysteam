<?php

namespace App\Http\Livewire\Bank;

use App\Models\BankTransaction;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\PayableTransaction;
use App\Models\PayableVoucher;
use App\Models\PurchaseOrder;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Transactions extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function render()
    {
        $bankTransactions = BankTransaction::searchBankTransactions($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.bank.transactions', 
            compact('bankTransactions'));
    }
}
