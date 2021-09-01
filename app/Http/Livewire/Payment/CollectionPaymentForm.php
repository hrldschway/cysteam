<?php

namespace App\Http\Livewire\Payment;

use Livewire\Component;
use App\Models\Collection;
use AttributeAccessor;

class CollectionPaymentForm extends Component
{
    public $collectionId;

    public $selectedWallet = false;

    public $useWalletAmount = 0;

    public $amount = 0;

    protected function rules()
    {
        return [
            'amount' => ['required', 'numeric', 'min:1'],
        ];
    }


    public function updatedAmount($value)
    {
        $this->validateOnly('amount');
    }

    public function updatedSelectedWallet($value)
    {
        $collection = Collection::find($this->collectionId);

        if (empty($this->amount) || $this->amount === null) {
            $this->amount = 0;
        }

        if ($value) {
            $walletBalance = $collection->customer->wallet->balance;

            $toPay = $collection->balance - $this->amount;

            if ($toPay > $walletBalance) {
                $this->useWalletAmount = $walletBalance;
                $this->amount = $this->amount + $this->useWalletAmount;
            }else if ($toPay <= $walletBalance){
                $this->useWalletAmount = $toPay;
                $this->amount = round($this->useWalletAmount + $this->amount, 2);
            }
        }else{
            if ($this->amount > $this->useWalletAmount) {
                $this->amount = round($this->amount - $this->useWalletAmount, 2);
            }else{
                $this->amount = round($this->useWalletAmount - $this->amount, 2);
            }

            $this->useWalletAmount = 0;
            $this->validateOnly('amount');
        }
    }

    public function mount($collectionId)
    {
        $this->collectionId = $collectionId;
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);
        return view('livewire.payment.collection-payment-form', compact('collection'));
    }
}
