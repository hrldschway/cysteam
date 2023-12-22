<?php

namespace App\Http\Livewire\Deduction\Wallet;

use App\Enums\WalletTransactionType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $collectionTransaction;
    public $selectedWalletTransactions = [];
    public $walletAmount = 0;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function updatedSelectedWalletTransactions()
    {
        $this->reset('walletAmount');

        $walletTransactions = WalletTransaction::whereIn('id', $this->selectedWalletTransactions)->get();

        if ($walletTransactions) {
            foreach ($walletTransactions as $walletTransaction) {
                $this->walletAmount += $walletTransaction->remaining_amount;
            }
        }

        $this->emit('getWalletAmount', $this->walletAmount, $this->selectedWalletTransactions);
    }

    // public function useWallet()
    // {
    //     $this->emit('getWalletAmount', $this->walletAmount, $this->selectedWalletTransactions);
    // }

    public function mount($collectionTransactionId, $walletTransactionIds = [], $walletAmount = 0)
    {
        $this->collectionTransaction = CollectionTransaction::find($collectionTransactionId);
        $this->selectedWalletTransactions = $walletTransactionIds;
        $this->walletAmount = $walletAmount;
    }

    public function render()
    {
        $wallet = Wallet::where('partner_type', get_class($this->collectionTransaction->collection->customer))
            ->where('partner_id', $this->collectionTransaction->collection->customer->id)
            ->first();

        $walletTransactions = $wallet->walletTransactions()
            ->where('type', '!=', WalletTransactionType::LESS)
            ->where('remaining_amount', '!=', 0)
            ->orderBy('remaining_amount')->get();

        return view('livewire.deduction.wallet.index', 
            compact('walletTransactions'));
    }
}
