<?php

namespace App\Http\Livewire\Modal\WalletTransaction;

use App\Models\WalletTransaction;
use LivewireUI\Modal\ModalComponent;

class PaymentAmountDetails extends ModalComponent
{
    public $walletTransactionId;

    public function mount($walletTransactionId)
    {
        $this->walletTransactionId = $walletTransactionId;
    }

    public function render()
    {
        $walletTransaction = WalletTransaction::find($this->walletTransactionId);

        return view('livewire.modal.wallet-transaction.payment-amount-details', compact('walletTransaction'));
    }
}
