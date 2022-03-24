<?php

namespace App\Http\Livewire\Payment;

use App\Enums\PaymentType;
use App\Enums\WalletTransactionType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Models\PaymentAmountDetail;
use App\Models\WalletTransaction;
use App\Traits\CollectionTrait;
use App\Traits\WalletTrait;
use Livewire\Component;

class Form extends Component
{
    use WalletTrait, CollectionTrait;

    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $amount = 0;
    public $walletAmount = 0;
    public $selectedWalletTransactions = [];
    public $remainingAmount;
    public $walletBalance;
    public $isUseWallet = false;

    protected $listeners = ['getWalletAmount', 'toggleWalletOff'];

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'payment.amount_to_words' => ['required'],
            'payment.business_style' => ['nullable'],
            'payment.date' => ['required'],
            'payment.payment_for' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getWalletAmount($amount, $walletTransactionIds = [])
    {
        $this->walletAmount = $amount;
        $this->selectedWalletTransactions = $walletTransactionIds;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        if ($collectionTransaction->balance > $this->walletAmount) {
            $this->remainingAmount = $collectionTransaction->balance - $this->walletAmount;
        } elseif ($collectionTransaction->balance < $this->walletAmount) {
            $this->remainingAmount = 0;
        }

        if ($this->walletAmount == 0) {
            $this->isUseWallet = false;
        }
    }

    public function toggleWalletOff()
    {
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

        $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
        $amount = $inputAmount + $this->walletAmount;
        $balance = $collectionTransaction->balance;

        $this->payment->amount = $amount;

        if ($this->payment->amount > $balance) {
            $this->payment->change = $amount - $balance;
        }

        if ($this->walletAmount > $balance) {
            if ($inputAmount) {
                $this->payment->change = $this->payment->amount;
            }

            $this->payment->amount = $balance + $inputAmount;
        }

        if ($this->payment->amount >= $balance) {
            $this->payment->is_full = true;
        }

        $collection = Collection::find($this->collectionId);
        $customer = $collection->customer;

        $this->payment->collection_transaction_id = $collectionTransaction->id;
        $this->payment->customer_id = $customer->id;
        $this->payment->user_id = auth()->user()->id;
        $this->payment->save();

        if (count($this->selectedWalletTransactions) > 0) {
            $walletTransactions = WalletTransaction::whereIn('id', $this->selectedWalletTransactions)->orderBy('amount')->get();
            $usedInputAmount = $inputAmount;
            $remainingBalance = $balance;

            foreach ($walletTransactions as $walletTransaction) {
                if ($remainingBalance == 0) {
                    break;
                }

                $paymentAmountDetail = new PaymentAmountDetail();
                $paymentAmountDetail->wallet_transaction_id = $walletTransaction->id;
                $paymentAmountDetail->source_id = $this->payment->id;
                $paymentAmountDetail->source_type = get_class($this->payment);
                $paymentAmountDetail->input_amount = $usedInputAmount;
                $paymentAmountDetail->wallet_amount = $remainingBalance;
                
                if ($walletTransaction->amount < $remainingBalance) {
                    $paymentAmountDetail->wallet_amount = $walletTransaction->amount;

                    $walletTransaction->is_used = true;
                }

                $paymentAmountDetail->save();

                $walletTransaction->remaining_amount = $walletTransaction->amount - $paymentAmountDetail->wallet_amount;
                $walletTransaction->save();

                $remainingBalance -= $paymentAmountDetail->wallet_amount;
                $usedInputAmount = 0;
                
                $this->transaction($this->payment, $customer, WalletTransactionType::LESS(), $paymentAmountDetail->wallet_amount);
            }
        } else {
            $paymentAmountDetail = new PaymentAmountDetail();
            $paymentAmountDetail->source_id = $this->payment->id;
            $paymentAmountDetail->source_type = get_class($this->payment);
            $paymentAmountDetail->input_amount = $inputAmount;
            $paymentAmountDetail->save();
        }
        
        return redirect()->route('payments.receipt', [$customer->id, $this->payment->id]);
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

        return view('livewire.payment.form', compact('collection', 'collectionTransaction', 'paymentTypes', 'wallet'));
    }
}
