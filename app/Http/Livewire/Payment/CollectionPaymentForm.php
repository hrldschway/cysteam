<?php

namespace App\Http\Livewire\Payment;

use Livewire\Component;
use App\Models\Collection;
use App\Models\CollectionTransaction;

class CollectionPaymentForm extends Component
{
    public $collectionId, $collectionTransactionId;

    public $amount = 0;

    public $walletAmount = null;

    public $remainingBalance, $remainingAmount;

    public $walletBalance;

    protected function rules()
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.1'],
            'walletAmount' => ['nullable', 'numeric', 'min:0', 'lte:' . $this->walletBalance, 'lte:' . $this->remainingBalance],
        ];
    }

    public function updatedWalletAmount($value)
    {
        $this->walletAmount = 0;
        $this->remainingAmount = $this->remainingBalance;

        if ($value > 0) {
            $this->walletAmount = $value;
            $this->remainingAmount = $this->remainingAmount - $this->walletAmount;
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getCollection()
    {
        return Collection::find($this->collectionId);
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId = $collectionTransactionId;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $this->remainingBalance = $collectionTransaction->balance;
        $this->remainingAmount = $this->remainingBalance;

        $collection = $this->getCollection();
        $this->walletBalance = $collection->customer->wallet->balance;
    }

    public function render()
    {
        $collection = $this->getCollection();

        return view('livewire.payment.collection-payment-form', compact('collection'));
    }
}
