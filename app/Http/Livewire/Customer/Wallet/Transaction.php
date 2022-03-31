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
    public $selectedSource = 'All';
    public $selectedType = 'All';

    public function updatedSelectedSource()
    {
        $this->resetPage();
    }

    public function updatedSelectedType()
    {
        $this->resetPage();
    }

    public function getWalletTransactions()
    {
        $wallet = Wallet::find($this->walletId);

        $walletTransactions = $wallet->walletTransactions();

        if ($this->selectedSource != 'All') {
            $walletTransactions->where('source_type', $this->selectedSource);
        }

        if ($this->selectedType != 'All') {
            $walletTransactions->where('type', $this->selectedType);
        }

        return $walletTransactions->orderByDesc('id')->paginate();
    }

    public function mount($walletId)
    {
        $this->walletId = $walletId;
    }

    public function render()
    {
        $walletTransactions = $this->getWalletTransactions();
        
        $sources = [];

        foreach ($walletTransactions->groupBy('source_type') as $key => $walletTransaction) {
            $sources[] = $key;
        }
        
        $types = WalletTransactionType::getValues();

        return view('livewire.customer.wallet.transaction', compact('walletTransactions', 'sources', 'types'));
    }
}
