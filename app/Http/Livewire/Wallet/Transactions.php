<?php

namespace App\Http\Livewire\Wallet;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $walletId;

    public $selectedWalletTransaction;

    public function mount($walletId)
    {
        $this->walletId = $walletId;
    }

    public function render()
    {
        $wallet = Wallet::find($this->walletId);

        $walletTransactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->when($this->selectedWalletTransaction == 'isClaim', function($query){
                $query->where('source_type', '=', 'App\Models\Claim');
            })
            ->when($this->selectedWalletTransaction == 'isBadOrder', function($query){
                $query->where('source_type', '=', 'App\Models\BadOrder');
            })
            ->when($this->selectedWalletTransaction == 'isPayment', function($query){
                $query->where('source_type', '=', 'App\Models\Payment');
            })
            ->when($this->selectedWalletTransaction == 'isCart', function($query){
                $query->where('source_type', '=', 'App\Models\Cart');
            })
            ->when($this->selectedWalletTransaction == 'isRefund', function($query){
                $query->where('source_type', '=', 'App\Models\Refund');
            })
            ->when($this->selectedWalletTransaction == 'isDeduction', function($query){
                $query->where('source_type', '=', 'App\Models\Deduction');
            })
            ->when($this->selectedWalletTransaction == 'isSalesReturn', function($query){
                $query->where('source_type', '=', 'App\Models\SalesReturn');
            })
            ->orderByDesc('id')->paginate();

        return view('livewire.wallet.transactions', compact('walletTransactions', 'wallet'));
    }
}
