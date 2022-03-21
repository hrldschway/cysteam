<?php

namespace App\Http\Livewire\Payment;

use App\Enums\PaymentType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Models\WalletTransaction;
use Livewire\Component;

class Form extends Component
{
    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $amount = 0;

    public $walletAmount = 0;

    public $remainingBalance, $remainingAmount;

    public $walletBalance;

    public $selectedWalletTransactions = [];

    public function updatedSelectedWalletTransactions()
    {
        //
    }

    public function savePayment()
    {
        //
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId =$collectionTransactionId;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $this->remainingBalance = $collectionTransaction->balance;
        $this->remainingAmount = $this->remainingBalance;

        $collection = Collection::find($this->collectionId);
        $this->walletBalance = $collection->customer->wallet->balance;

        $this->payment = new Payment();
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);
        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $paymentTypes = PaymentType::getValues();

        $wallet = $collection->customer->wallet;

        return view('livewire.payment.form', compact('collection', 'collectionTransaction', 'paymentTypes', 'wallet'));
    }
}
