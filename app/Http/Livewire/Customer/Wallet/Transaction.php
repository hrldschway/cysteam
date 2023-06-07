<?php

namespace App\Http\Livewire\Customer\Wallet;

use App\Enums\WalletTransactionType;
use App\Models\Wallet;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $walletId;

    public function updatedSelectedSource()
    {
        $this->resetPage();
    }

    public function getWalletTransactions()
    {
        $wallet = Wallet::find($this->walletId);

        $walletTransactions = $wallet->walletTransactions();

        return $walletTransactions->orderByDesc('id')->paginate();
    }

    public function mount($walletId)
    {
        $this->walletId = $walletId;
    }

    public function render()
    {
        $walletTransactions = $this->getWalletTransactions();

        return view('livewire.customer.wallet.transaction', compact('walletTransactions'));
    }
}
