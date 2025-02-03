<?php

namespace App\Http\Livewire\Payment;

use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\ReceiptLoanBalance;
use App\Traits\CollectionTrait;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use App\Traits\Lending\LoanHelperTrait;

class RepaymentForm extends Component
{
  use CollectionTrait;
  use Paymentable;
  use LoanHelperTrait;

  public $collectionId, $collectionTransactionId;
  public $loanPrincipalBalance;
  public Payment $payment;

  public $loan;
  public $amortizationSchedule;

  public $principal_amount = 0;
  public $interest_amount = 0;
  public $vat_amount = 0;
  public $remainingAmount;


  public $interestBalance = 0;
  public $vatBalance = 0;
  public $principalBalance = 0;

  public $totalPrincipalPayment = 0;
  public $totalInterestPayment = 0;
  public $totalVatPayment = 0;

  public $collectionTransaction;

  public $missedAmoritizationPaymentCount = 0;
  public $totalPrincipalAmountPaid = 0;
  public $totalInterestAmountPaid = 0;
  public $totalVatAmountPaid = 0;
  public $totalPayableInterestAmount = 0;

  public $generatedInterests = [];

  protected function rules()
  {
    return [
      'payment.amount' => ['nullable', 'numeric', 'gt:0'],
      'payment.date' => ['required'],
      'payment.payment_type' => ['required'],
      'payment.bank'  => [$this->payment->payment_type == PaymentType::CHECK ? 'required' : 'nullable'],
      'payment.check_number' => [$this->payment->payment_type == PaymentType::CHECK ? 'required' : 'nullable'],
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

  public function getCustomValidation()
  {
    $nextCT = CollectionTransaction::where('loan_id', $this->collectionTransaction->loan_id)
      ->where('due_date_at', '>', $this->collectionTransaction->due_date_at)
      ->where('source_type', AmortizationSchedule::class)
      ->whereNotNull('due_date_at')
      ->orderBy('due_date_at')
      ->first();

    if (!is_null($nextCT)) {
      $totalPrincipalAmountOfCurrentAndNextCT = $this->collectionTransaction->principal_balance + $nextCT->principal_balance;
      $totalInterestAmountOfCurrentAndNextCT = $this->collectionTransaction->interest_balance + $nextCT->interest_balance;

      if ($this->principal_amount > $totalPrincipalAmountOfCurrentAndNextCT) {
        return  session()->flash('message', '₱' . number_format($totalPrincipalAmountOfCurrentAndNextCT, 2) . ' is the maximum principal amount allowed.');
      }

      if ($this->interest_amount > $totalInterestAmountOfCurrentAndNextCT) {
        return  session()->flash('message', '₱' . number_format($totalInterestAmountOfCurrentAndNextCT, 2) . ' is the maximum interest amount allowed.');
      }
    }
  }

  public function savePayment($isRedirectToCashReceipt = false)
  {
    $this->getCustomValidation();
    $this->validate();

    if ($this->principal_amount > $this->loanPrincipalBalance) {
      return  session()->flash('message', "You can't make this repayment because you're paying back a sum that exceeds the principal balance.");
    }

    if (!$this->principal_amount && !$this->interest_amount && !$this->vat_amount) {

      return  session()->flash('message', 'The amount field is required.');
    }

    $this->payment($this->collectionTransaction, $isRedirectToCashReceipt);
  }

  private function payment($collectionTransaction, $isRedirectToCashReceipt)
  {
    $this->validate();

    $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
    $amount = $inputAmount;
    $balance = $collectionTransaction->balance;

    $principalDifference = 0;
    $interestDifference = 0;
    $vatDifference = 0;

    $nextCT = CollectionTransaction::where('loan_id', $collectionTransaction->loan_id)
      ->where('due_date_at', '>', $collectionTransaction->due_date_at)
      ->where('source_type', AmortizationSchedule::class)
      ->whereNotNull('due_date_at')
      ->orderBy('due_date_at')
      ->first();

    if (!is_null($nextCT)) {
      if ($this->principal_amount > $collectionTransaction->principal_balance) {
        $principalDifference = $this->principal_amount - $collectionTransaction->principal_balance;
        $nextCT->balance -= $principalDifference;
        $nextCT->principal_balance -= $principalDifference;
        $nextCT->save();
      }

      if ($this->interest_amount > $collectionTransaction->interest_balance) {
        $interestDifference = $this->interest_amount - $collectionTransaction->interest_balance;
        $nextCT->balance -= $interestDifference;
        $nextCT->interest_balance -= $interestDifference;
        $nextCT->save();
      }

      if ($this->vat_amount > $collectionTransaction->vat_balance) {
        $vatDifference = $this->vat_amount - $collectionTransaction->vat_balance;
        $nextCT->balance -= $vatDifference;
        $nextCT->vat_balance -= $vatDifference;
        $nextCT->save();
      }
    }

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

      $loan = $collectionTransaction->loan;

      if ($this->principal_amount > 0) {
        $this->makeRepayment(
          $collectionTransaction,
          $loan,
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
          $loan,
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

        // Make repayment for generated interest if interest is more than amortization schedule interest balance
        // $paymentAmountForGeneratedInterest = $this->interest_amount - $collectionTransaction->interest_balance;
        // if ($paymentAmountForGeneratedInterest > 0 && $collectionTransaction->extra_parameter != 'Generated Interest') {
        // 	$this->generatedInterests = CollectionTransaction::where('loan_id', $this->loan->id)->where('reference_id', $this->collectionTransactionId)->where('extra_parameter', 'Generated Interest')->where('balance', '>', 0)->get();

        // 	foreach($this->generatedInterests as $generatedInterestCollectionTransaction) {
        // 		if ($paymentAmountForGeneratedInterest >= $generatedInterestCollectionTransaction->balance) {
        // 			$this->makeRepayment($generatedInterestCollectionTransaction, $loan, PaymentAmountType::LENDING_LOAN_INTEREST,
        // 				$transactionCode,
        // 				[
        // 					'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
        // 					'amount' => $generatedInterestCollectionTransaction->balance,
        // 					'payment_type' => $this->payment->payment_type,
        // 					'user_id' => auth()->user()->id,
        // 					'principal_balance' => 0,
        // 					'interest_balance' => 0,
        // 					'vat_balance' => 0
        // 				]
        // 			);

        // 			if ($loan->vat_percentage > 0) {
        // 				$this->makeRepayment($generatedInterestCollectionTransaction, $loan, PaymentAmountType::LENDING_LOAN_VAT,
        // 					$transactionCode,
        // 					[
        // 						'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
        // 						'amount' => $generatedInterestCollectionTransaction->balance * $loan->vat_percentage,
        // 						'payment_type' => $this->payment->payment_type,
        // 						'user_id' => auth()->user()->id,
        // 						'principal_balance' => 0,
        // 						'interest_balance' => 0,
        // 						'vat_balance' => 0
        // 					]
        // 				);
        // 			}

        // 			$paymentAmountForGeneratedInterest -= $generatedInterestCollectionTransaction->balance;
        // 		}else{
        // 			$this->makeRepayment($generatedInterestCollectionTransaction, $loan, PaymentAmountType::LENDING_LOAN_INTEREST,
        // 				$transactionCode,
        // 				[
        // 					'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
        // 					'amount' => $paymentAmountForGeneratedInterest,
        // 					'payment_type' => $this->payment->payment_type,
        // 					'user_id' => auth()->user()->id,
        // 					'principal_balance' => 0,
        // 					'interest_balance' => 0,
        // 					'vat_balance' => 0
        // 				]
        // 			);

        // 			if ($loan->vat_percentage > 0) {
        // 				$this->makeRepayment($generatedInterestCollectionTransaction, $loan, PaymentAmountType::LENDING_LOAN_VAT,
        // 					$transactionCode,
        // 					[
        // 						'date' => Carbon::parse($this->payment->date)->format('Y-m-d'),
        // 						'amount' => $paymentAmountForGeneratedInterest * $loan->vat_percentage,
        // 						'payment_type' => $this->payment->payment_type,
        // 						'user_id' => auth()->user()->id,
        // 						'principal_balance' => 0,
        // 						'interest_balance' => 0,
        // 						'vat_balance' => 0
        // 					]
        // 				);
        // 			}
        // 		}
        // 	}
        // }
      }

      if ($this->vat_amount > 0) {
        $this->makeRepayment(
          $collectionTransaction,
          $loan,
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

      $totalPrincipalPayment = CollectionTransaction::where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
        ->where('loan_id', $loan->id)
        ->whereNull('deleted_at')
        ->sum('amount');
      $totalInterestPayment = CollectionTransaction::where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
        ->where('loan_id', $loan->id)
        ->whereNull('deleted_at')
        ->sum('amount');
      $totalVatPayment = CollectionTransaction::where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)
        ->where('loan_id', $loan->id)
        ->whereNull('deleted_at')
        ->sum('amount');

      $totalPaymentCount = ReceiptLoanBalance::where('loan_id', $loan->id)->count();

      $references = ($totalPaymentCount + 1) . '-' . $loan->loan_number . '-' . $loan->borrower->borrower_no;

      $receiptLoanBalance = new ReceiptLoanBalance;

      $receiptLoanBalance->collection_transaction_id = $collectionTransaction->id;
      $receiptLoanBalance->loan_id = $loan->id;
      $receiptLoanBalance->reference = $references;
      $receiptLoanBalance->transaction_code = $transactionCode;
      $receiptLoanBalance->principal_amount = $this->principal_amount ?? 0;
      $receiptLoanBalance->interest_amount = $this->interest_amount ?? 0;
      $receiptLoanBalance->vat_amount = $this->vat_amount ?? 0;
      $receiptLoanBalance->penalty_amount = 0.00;
      $receiptLoanBalance->principal_balance = max(0, $loan->amount - $totalPrincipalPayment);
      $receiptLoanBalance->interest_balance = max(0, $loan->total_interest - $totalInterestPayment);
      $receiptLoanBalance->vat_balance =  max(0, $loan->total_vat - $totalVatPayment);
      $receiptLoanBalance->penalty_balance = 0.00;

      $receiptLoanBalance->save();

      // Disabled auto adjustment of due date after payment
      // if ($this->principal_amount <= 0 && $this->interest_amount > 0) {
      // 	$newDueDateAt = $newDueDateAt = $this->getNewDueDate($collectionTransaction, $collectionTransaction->due_date_at);

      // 	$collectionTransaction->due_date_at = $newDueDateAt;
      // 	$collectionTransaction->save();

      // 	$this->adjustLoanCollectionTransactionDueDate($collectionTransaction, $collectionTransaction->due_date_at);
      // }

      DB::commit();

      $paymentCollectionTransactionId = CollectionTransaction::select('id')->where('transaction_code', $transactionCode)->pluck('id')->first();

      return $isRedirectToCashReceipt ? redirect()->route('loans.printCashReceipt', [$paymentCollectionTransactionId, $this->loan->id]) :
        redirect()->route('collections.transactions', $this->collectionTransaction->collection->customer->id);
    } catch (\Throwable $th) {
      DB::rollBack();
    } catch (\Exception $e) {
      DB::rollBack();
    }
  }

  public function updatedInterestAmount($value)
  {
    if (!$value || !is_numeric($value)) {
      $this->interest_amount = 0;
    }
    $this->calculateVat();
  }

  public function calculateVat()
  {
    $this->vat_amount = $this->interest_amount * $this->loan->vat_percentage;
  }

  public function mount($collectionId, $collectionTransactionId)
  {
    $this->collectionId = $collectionId;
    $this->collectionTransactionId = $collectionTransactionId;

    $this->collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
    $this->loan = Loan::find($this->collectionTransaction->loan_id);

    $this->amortizationSchedule = AmortizationSchedule::find($this->collectionTransaction->source_id);

    $this->totalPrincipalPayment = (float)CollectionTransaction::where('loan_id', $this->loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');

    $this->totalInterestPayment = (float)CollectionTransaction::where('loan_id', $this->loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');

    $this->totalVatPayment = (float)CollectionTransaction::where('loan_id', $this->loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');

    $this->principalBalance = $this->loan->amount - $this->totalPrincipalPayment;
    $this->interestBalance = $this->loan->total_interest - $this->totalInterestPayment;
    $this->vatBalance = $this->loan->total_vat - $this->totalVatPayment;

    $this->remainingAmount = ($this->loan->amount + $this->loan->total_interest + $this->loan->total_vat) - ($this->totalPrincipalPayment + $this->totalInterestPayment + $this->totalVatPayment);
    $this->payment = new Payment();
    $this->loanPrincipalBalance = $this->principalBalance;

    $this->totalPrincipalAmountPaid = (float)CollectionTransaction::where('collection_id', $this->collectionId)->where('loan_id', $this->loan->id)->where('reference_id', $this->collectionTransactionId)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
    $this->totalInterestAmountPaid = (float)CollectionTransaction::where('collection_id', $this->collectionId)->where('loan_id', $this->loan->id)->where('reference_id', $this->collectionTransactionId)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
    $this->totalVatAmountPaid = (float)CollectionTransaction::where('collection_id', $this->collectionId)->where('loan_id', $this->loan->id)->where('reference_id', $this->collectionTransactionId)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');

    $this->totalPayableInterestAmount  = (float)CollectionTransaction::where('collection_id', $this->collectionId)->where('loan_id', $this->loan->id)->where('source_type', 'App\Models\AmortizationSchedule')->where('reference_id', $this->collectionTransactionId)->where('type', 'add')->where('extra_parameter', 'Generated Interest')->where('balance', '>', 0)->sum('balance');

    if ($this->collectionTransaction->extra_parameter != 'Generated Interest') {
      $this->generatedInterests = CollectionTransaction::where('loan_id', $this->loan->id)
        ->where('reference_id', $this->collectionTransactionId)
        ->where('extra_parameter', 'Generated Interest')
        ->get();
    }
  }

  public function render()
  {
    $collection = Collection::find($this->collectionId);
    $customer = $collection->customer;
    $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
    $paymentTypes = PaymentType::getValues();

    $amortizationSchedule = AmortizationSchedule::find($collectionTransaction->source_id);

    if ($this->collectionTransaction->reference_id && $this->collectionTransaction->extra_parameter == 'Generated Interest') {
      $this->missedAmoritizationPaymentCount = CollectionTransaction::where('loan_id', $this->loan->id)->where('amortization_schedule_id', $this->amortizationSchedule->id)->where('extra_parameter', 'Generated Interest')->count();
      if ($this->missedAmoritizationPaymentCount > 0) {
        $this->missedAmoritizationPaymentCount = $this->ordinal($this->missedAmoritizationPaymentCount + 1);
      }
    }

    return view(
      'livewire.payment.repayment-form',
      compact(
        'collection',
        'collectionTransaction',
        'paymentTypes',
        'amortizationSchedule',
        'customer'
      )
    );
  }

  public function ordinal($number)
  {
    $suffixes = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];

    if ((($number % 100) >= 11) && (($number % 100) <= 13))
      return $number . 'th';
    else
      return $number . $suffixes[$number % 10];
  }
}
