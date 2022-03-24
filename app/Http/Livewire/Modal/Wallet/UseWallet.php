<?php

namespace App\Http\Livewire\Modal\Wallet;

use App\Enums\WalletTransactionType;
use App\Models\Customer;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use LivewireUI\Modal\ModalComponent;

class UseWallet extends ModalComponent
{
    public $customerId;
    public $selectedWalletTransactions = [];
    public $walletAmount = 0;

    public function updatedSelectedWalletTransactions()
    {
        $this->reset('walletAmount');

        $walletTransactions = WalletTransaction::whereIn('id', $this->selectedWalletTransactions)->get();

        if ($walletTransactions) {
            foreach ($walletTransactions as $walletTransaction) {
                $this->walletAmount += $walletTransaction->remaining_amount;
            }
        }
    }

    public function useWallet()
    {
        $this->emit('getWalletAmount', $this->walletAmount, $this->selectedWalletTransactions);
        $this->closeModal();
    }

    public function close()
    {
        $this->emit('toggleWalletOff');
        $this->closeModal();
    }

    public static function closeModalOnEscape(): bool
    {
        return false;
    }
    
    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function mount($customerId, $walletTransactionIds = [], $walletAmount = 0)
    {
        $this->customerId = $customerId;
        $this->selectedWalletTransactions = $walletTransactionIds;
        $this->walletAmount = $walletAmount;
    }

    public function render()
    {
        $customer = Customer::find($this->customerId);

        $wallet = Wallet::where('partner_type', get_class($customer))
            ->where('partner_id', $customer->id)
            ->first();

        $walletTransactions = $wallet->walletTransactions()
            ->where('type', '!=', WalletTransactionType::LESS)
            ->where('remaining_amount', '!=', 0)
            ->orderBy('remaining_amount')->get();

        return view('livewire.modal.wallet.use-wallet', compact('customer', 'wallet', 'walletTransactions'));
    }
}
