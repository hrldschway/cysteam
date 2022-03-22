<?php

namespace App\Http\Livewire\Payment;

use App\Enums\PaymentType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\User;
use App\Models\WalletTransaction;
use Livewire\Component;

class Form extends Component
{
    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $amount = 0;

    public $walletAmount = 0;

    public $remainingAmount;

    public $walletBalance;

    public $isUseWallet = false;

    protected $listeners = ['getWalletAmount'];

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'payment.amount_to_words' => ['required'],
            'payment.business_style' => ['nullable'],
            'payment.date' => ['required'],
            'payment.payment_for' => ['nullable'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getWalletAmount($amount)
    {
        $this->walletAmount = $amount;

        $collectionTransaction = CollectionTransaction::find($this->collectionId);

        if ($collectionTransaction->balance > $this->walletAmount) {
            $this->remainingAmount = $collectionTransaction->balance - $this->walletAmount;
        } elseif ($collectionTransaction->balance < $this->walletAmount) {
            $this->remainingAmount = 0;
        }

        if ($this->walletAmount == 0) {
            $this->isUseWallet = false;
        }
    }

    public function savePayment()
    {
        $this->validate();

        if ($this->walletAmount == 0 && !$this->payment->amount) {
            $this->addError('payment.amount', "The amount field is required.");
            return;
        }

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        $amount = $this->payment->amount + $this->walletAmount;

        if ($this->walletAmount > $collectionTransaction->balance) {
            $this->payment->amount = $collectionTransaction->balance;
            // $this->payment->save();
            dd($this->payment);
        }

        // dd($this->selectedWalletTransactions);
        dd('wtf');

        // if ($this->selectedWalletTransactions && $this->walletAmount > 0) {

        // }
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId =$collectionTransactionId;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $this->remainingAmount = $collectionTransaction->balance;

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
        // dd($collection);

        return view('livewire.payment.form', compact('collection', 'collectionTransaction', 'paymentTypes', 'wallet'));
    }
}
