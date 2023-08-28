<?php

namespace App\Http\Livewire\Payment;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use Livewire\Component;

class PenaltyForm extends Component
{
    use CollectionTrait;

    public $collectionId;
    public $collectionTransactionId;
    public Payment $payment;

    public $totalPenaltyAmount = 0;
    public $totalPenaltyVatAmount = 0;

    public $penalty_amount=0;
    public $penalty_vat_amount = 0;

	public $loan;

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'gt:0'],
            'payment.date' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
            'payment.payment_amount_type' => ['nullable'],
            'penalty_amount' => ['required', 'numeric', 'between:0,9999999999.99', 'gt:0', 'min:0', function ($attr, $val, $fail) {
                if (bccomp($val, $this->totalPenaltyAmount) === 1) {
                    $fail('The paid amount exceeds the penalty balance.');  
                }
            }],
        ];
    }

    public function updatedPenaltyAmount($value)
    {
		if (!$value || !is_numeric($value)) {
            $this->penalty_amount = 0;
        }
        $this->calculatePenaltyVatAmount();
    }

    public function calculatePenaltyVatAmount()
    {
        $this->penalty_vat_amount = $this->penalty_amount * ((float)$this->loan->vat_percentage ?? 0);
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId = $collectionTransactionId;
		

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
		$this->loan = $collectionTransaction->loan;

        $amount = floatval($collectionTransaction->balance);

        $this->totalPenaltyAmount = $amount / (1 + env('TAX'));
        $this->totalPenaltyVatAmount = $amount - $this->totalPenaltyAmount;

        $this->payment = new Payment();
        $this->calculatePenaltyVatAmount();
    }

    private function payment($collectionTransaction)
    {
        $collection = Collection::find($this->collectionId);

        $paymentAmount = $this->penalty_amount + $this->penalty_vat_amount;
        $balance = $collectionTransaction->balance;

        $this->payment->amount = $paymentAmount;

        if ($this->payment->amount >= $balance) {
            $this->payment->amount = $balance;
            $this->payment->is_full = true;
        }

        $transactionCode = $collectionTransaction->source_id . rand(1, 999999) . time() . auth()->user()->id;

        if ($this->penalty_amount > 0) {
            $penaltyPayment = new Payment([
                'collection_transaction_id' => $collectionTransaction->id,
                'customer_id' => $collection->customer_id,
                'user_id' => auth()->user()->id,
                'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
                'amount' => $this->penalty_amount,
                'amount_to_words' => convertNumberToWords($this->penalty_amount),
                'payment_type' => $this->payment->payment_type,
                'payment_amount_type' => PaymentAmountType::PENALTY
            ]);

            $penaltyPayment->save();

            $this->loanPenaltyPaymentCollectionTransaction(
                $penaltyPayment,
                $collection->customer,
                CollectionTransactionType::PAYMENT(),
                $this->penalty_amount,
                null,
                $penaltyPayment->payment_amount_type,
                $transactionCode,
				$collectionTransaction->amortization_schedule_id
            );
        }

        if ($this->penalty_vat_amount > 0) {
            $penaltyVatPayment = new Payment([
                'collection_transaction_id' => $collectionTransaction->id,
                'customer_id' => $collection->customer_id,
                'user_id' => auth()->user()->id,
                'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
                'amount' => $this->penalty_vat_amount,
                'amount_to_words' => convertNumberToWords($this->penalty_vat_amount),
                'payment_type' => $this->payment->payment_type,
                'payment_amount_type' => PaymentAmountType::PENALTY_VAT
            ]);

            $penaltyVatPayment->save();

            $this->loanPenaltyPaymentCollectionTransaction(
                $penaltyVatPayment,
                $collection->customer,
                CollectionTransactionType::PAYMENT(),
                $this->penalty_vat_amount,
                null,
                $penaltyVatPayment->payment_amount_type,
                $transactionCode,
				$collectionTransaction->amortization_schedule_id
            );
        }
    }

    public function savePayment()
    {
        $this->validate();

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        $this->payment($collectionTransaction);

        return redirect()->route('collections.transactions', $collectionTransaction->collection->customer->id);
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);
        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $paymentTypes = PaymentType::getValues();
        $loan = $collectionTransaction->loan;

        return view(
            'livewire.payment.penalty-form',
            compact(
                'collection',
                'collectionTransaction',
                'paymentTypes',
                'loan'
            )
        );
    }
}
