<?php

namespace App\Http\Livewire\Payment;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use Livewire\Component;

class RepaymentForm extends Component
{
    use CollectionTrait;

    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $amount = 0;
    public $remainingAmount;
    

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'payment.date' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
            'payment.payment_amount_type' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function savePayment($isToSoa = false)
    {
        $this->validate();

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
           
        $this->payment($collectionTransaction);

        return $isToSoa
            ? redirect()->route('collections.transactions', $collectionTransaction->collection->customer->id)
            : redirect()->route('payments.receipt', [$collectionTransaction->customer->id, $this->payment->id]);
    }

    private function payment($collectionTransaction){
        $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
        $amount = $inputAmount + $this->walletAmount;
        $balance = $collectionTransaction->balance;

        $this->payment->amount = $amount;

        if ($this->walletAmount > $balance) {
            $this->payment->amount = $balance + $inputAmount;
        }

        if ($this->payment->amount >= $balance) {
            $this->payment->amount = $balance;
            $this->payment->is_full = true;
        }

        $this->payment->collection_transaction_id = $collectionTransaction->id;
        $this->payment->customer_id = $collectionTransaction->customer->id;
        $this->payment->user_id = auth()->user()->id;
        $this->payment->amount_to_words = convertNumberToWords($this->payment->amount);
        $this->payment->save();

        $this->collectionTransaction($this->payment, $this->payment->customer, CollectionTransactionType::PAYMENT(), $this->payment->amount);
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId =$collectionTransactionId;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $this->remainingAmount = $collectionTransaction->balance;

        $this->payment = new Payment();
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);
        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $paymentTypes = PaymentType::getValues();

        $amortizationSchedule = AmortizationSchedule::find($collectionTransaction->source_id);

        return view('livewire.payment.repayment-form', compact('collection', 'collectionTransaction', 'paymentTypes', 'amortizationSchedule'));
    }
}
