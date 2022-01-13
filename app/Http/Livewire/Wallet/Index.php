<?php

namespace App\Http\Livewire\Wallet;

use App\Models\Wallet;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $selectedFilter = 'All';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => '']
    ];

    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $wallets = Wallet::searchWallets($this->search)
        ->whereHas('walletTransactions')->orderByDesc('balance')->paginate();

        return view('livewire.wallet.index', compact('wallets'));
    }
}
