<?php

namespace App\Http\Livewire\Payment;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Livewire\Component;

class RepaymentForm extends Component
{
    use CollectionTrait;

    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $principal_amount;
    public $interest_amount;
    public $vat_amount;
    public $remainingAmount;
    

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'payment.date' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
            'payment.payment_amount_type' => ['nullable'],
            'principal_amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'interest_amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'vat_amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function savePayment()
    {
        $this->validate();

        if (!$this->principal_amount && !$this->interest_amount && !$this->vat_amount) {
           
            return  session()->flash('message', 'The amount field is required.');
        }

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
           
        $this->payment($collectionTransaction);

        return redirect()->route('collections.transactions', $collectionTransaction->collection->customer->id);
    }

    private function payment($collectionTransaction){
        $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
        $amount = $inputAmount;
        $balance = $collectionTransaction->balance;

        $transactionCode = $collectionTransaction->source_id . rand(1,999999) . time() . Auth()->user()->id;

        $this->payment->amount = $amount;

        if ($this->payment->amount >= $balance) {
            $this->payment->amount = $balance;
            $this->payment->is_full = true;
        }

        $collection = Collection::find($this->collectionId);
        $customer = $collection->customer;

        if ($this->principal_amount > 0) {
            $principalAmountPayment = new Payment();
            $principalAmountPayment->collection_transaction_id = $collectionTransaction->id;
            $principalAmountPayment->customer_id = $customer->id;
            $principalAmountPayment->user_id = auth()->user()->id;
            $principalAmountPayment->date = Carbon::parse($this->payment->date)->format('Y-m-d');
            $principalAmountPayment->amount = $this->principal_amount;
            $principalAmountPayment->amount_to_words = convertNumberToWords($principalAmountPayment->amount);
            $principalAmountPayment->payment_type = $this->payment->payment_type;
            $principalAmountPayment->bank = $this->payment->bank;
            $principalAmountPayment->check_number = $this->payment->check_number;
            $principalAmountPayment->payment_amount_type = PaymentAmountType::LENDING_LOAN_PRINCIPAL;
            $principalAmountPayment->save();

            $this->collectionTransaction($principalAmountPayment, $principalAmountPayment->customer, CollectionTransactionType::PAYMENT(), $principalAmountPayment->amount, null, PaymentAmountType::LENDING_LOAN_PRINCIPAL(), $transactionCode);
        }

        if ($this->vat_amount > 0) {
            $vatAmountPayment = new Payment();
            $vatAmountPayment->collection_transaction_id = $collectionTransaction->id;
            $vatAmountPayment->customer_id = $customer->id;
            $vatAmountPayment->user_id = auth()->user()->id;
            $vatAmountPayment->date = Carbon::parse($this->payment->date)->format('Y-m-d');;
            $vatAmountPayment->amount = $this->vat_amount;
            $vatAmountPayment->amount_to_words = convertNumberToWords($vatAmountPayment->amount);
            $vatAmountPayment->payment_type = $this->payment->payment_type;
            $vatAmountPayment->bank = $this->payment->bank;
            $vatAmountPayment->check_number = $this->payment->check_number;
            $vatAmountPayment->payment_amount_type = PaymentAmountType::LENDING_LOAN_VAT;
            $vatAmountPayment->save();

            $this->collectionTransaction($vatAmountPayment, $vatAmountPayment->customer, CollectionTransactionType::PAYMENT(), $vatAmountPayment->amount, null, PaymentAmountType::LENDING_LOAN_VAT(), $transactionCode);
        }

        if ($this->interest_amount > 0) {
            $interestAmountPayment = new Payment();
            $interestAmountPayment->collection_transaction_id = $collectionTransaction->id;
            $interestAmountPayment->customer_id = $customer->id;
            $interestAmountPayment->user_id = auth()->user()->id;
            $interestAmountPayment->date = Carbon::parse($this->payment->date)->format('Y-m-d');;
            $interestAmountPayment->amount = $this->interest_amount;
            $interestAmountPayment->amount_to_words = convertNumberToWords($interestAmountPayment->amount);
            $interestAmountPayment->payment_type = $this->payment->payment_type;
            $interestAmountPayment->bank = $this->payment->bank;
            $interestAmountPayment->check_number = $this->payment->check_number;
            $interestAmountPayment->payment_amount_type = PaymentAmountType::LENDING_LOAN_INTEREST;
            $interestAmountPayment->save();

            $this->collectionTransaction($interestAmountPayment , $interestAmountPayment->customer, CollectionTransactionType::PAYMENT(), $interestAmountPayment->amount, null, PaymentAmountType::LENDING_LOAN_INTEREST(), $transactionCode);
        }

        $transactions = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)
            ->where('source_type', '!=', Payment::class)->get();

        if ($transactions->sum('balance') == 0) {
            $loan = Loan::find($collectionTransaction->loan->id);
            $loan->state = LoanState::FULLY_PAID;
            $loan->save();
        }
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
