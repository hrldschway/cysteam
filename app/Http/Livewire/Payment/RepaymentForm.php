<?php

namespace App\Http\Livewire\Payment;

use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use App\Traits\CollectionTrait;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RepaymentForm extends Component
{
    use CollectionTrait;
    use Paymentable;

    public $collectionId, $collectionTransactionId;
    public $loanPrincipalBalance;
    public Payment $payment;

	public $loan;
	public $amortizationSchedule;

    public $principal_amount;
    public $interest_amount;
    public $vat_amount;
    public $remainingAmount;

	
	public $interestBalance = 0;
	public $vatBalance = 0;
	public $principalBalance = 0;

	public $totalPrincipalPayment = 0;
	public $totalInterestPayment = 0;
	public $totalVatPayment = 0;


    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'gt:0'],
            'payment.date' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable'],
            'payment.payment_amount_type' => ['nullable'],
            'principal_amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0', function ($attr, $val, $fail) {
                if ($val > $this->loanPrincipalBalance) {
                    $fail('The paid amount exceeds the loan balance.');
                }
            }],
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

    private function payment($collectionTransaction)
    {
        $this->validate();

        $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
        $amount = $inputAmount;
        $balance = $collectionTransaction->balance;

        $this->payment->amount = $amount;

        if ($this->payment->amount >= $balance) {
            $this->payment->amount = $balance;
            $this->payment->is_full = true;
        }

        $transactionCode = $collectionTransaction->source_id . rand(1, 999999) . time() . auth()->user()->id;

        try {
            DB::beginTransaction();

			$principalBalanceAfterPayment = $this->principalBalance - $this->principal_amount;
			$interestBalanceAfterPayment = $this->interestBalance - $this->interest_amount;
			$vatBalanceAfterPayment = $this->vatBalance - $this->vat_amount;
			
            if ($this->principal_amount > 0) {
                $this->makeRepayment(
                    $collectionTransaction,
                    PaymentAmountType::LENDING_LOAN_PRINCIPAL,
                    $transactionCode,
                    [
                        'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
                        'amount' => $this->principal_amount,
                        'payment_type' => $this->payment->payment_type,
                        'user_id' => auth()->user()->id,
						'principal_balance' => $principalBalanceAfterPayment,
						'interest_balance' => $interestBalanceAfterPayment,
						'vat_balance' => $vatBalanceAfterPayment
                    ]
                );
            }

            if ($this->interest_amount > 0) {
                $this->makeRepayment(
                    $collectionTransaction,
                    PaymentAmountType::LENDING_LOAN_INTEREST,
                    $transactionCode,
                    [
                        'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
                        'amount' => $this->interest_amount,
                        'payment_type' => $this->payment->payment_type,
                        'user_id' => auth()->user()->id,
						'principal_balance' => $principalBalanceAfterPayment,
						'interest_balance' => $interestBalanceAfterPayment,
						'vat_balance' => $vatBalanceAfterPayment
                    ]
                );
            }


            if ($this->vat_amount > 0) {
                $this->makeRepayment(
                    $collectionTransaction,
                    PaymentAmountType::LENDING_LOAN_VAT,
                    $transactionCode,
                    [
                        'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
                        'amount' => $this->vat_amount,
                        'payment_type' => $this->payment->payment_type,
                        'user_id' => auth()->user()->id,
						'principal_balance' => $principalBalanceAfterPayment,
						'interest_balance' => $interestBalanceAfterPayment,
						'vat_balance' => $vatBalanceAfterPayment
                    ]
                );
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public function updatedInterestAmount()
    {
        $this->calculateVat();
    }

    public function calculateVat()
    {
        if ($this->interest_amount > 0) {
            $this->vat_amount = $this->interest_amount * env('TAX');
        } else {
            $this->vat_amount = 0;
        }
    }

    public function mount($collectionId, $collectionTransactionId)
    {
		$this->collectionId = $collectionId;
        $this->collectionTransactionId = $collectionTransactionId;

		
		$collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
		$this->loan = Loan::find($collectionTransaction->loan_id);
		$this->amortizationSchedule = AmortizationSchedule::find($collectionTransaction->source_id);
		$this->totalPrincipalPayment = (Float)CollectionTransaction::where('loan_id', $this->loan->id)
			->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
			->sum('amount');
		
		$this->totalInterestPayment = (Float)CollectionTransaction::where('loan_id', $this->loan->id)
			->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
			->sum('amount');

		$this->totalVatPayment = (Float)CollectionTransaction::where('loan_id', $this->loan->id)
			->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)
			->sum('amount');

		$this->principalBalance = $this->loan->amount - $this->totalPrincipalPayment;
		$this->interestBalance = $this->loan->total_interest - $this->totalInterestPayment;
		$this->vatBalance = $this->loan->total_vat - $this->totalVatPayment;
		

		$this->remainingAmount = ($this->loan->amount + $this->loan->total_interest + $this->loan->total_vat) - ($this->totalPrincipalPayment + $this->totalInterestPayment + $this->totalVatPayment);

        $this->payment = new Payment();
        $this->loanPrincipalBalance = $this->principalBalance;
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
