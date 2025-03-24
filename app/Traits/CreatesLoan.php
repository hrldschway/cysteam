<?php

namespace App\Traits;

use App\Enums\BorrowerApplicationState;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Enums\RepaymentFrequencyEnum;
use App\Exceptions\LoanApplicationException;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Models\LoanSetting;
use App\Models\Payment;
use App\Models\ReceiptLoanBalance;
use App\Services\Lending\AmortizationScheduleService;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait CreatesLoan
{
  use CollectionTrait, Paymentable;

  public function createLoan(
    Borrower $borrower,
    float $amount
  ) {
    return DB::transaction(function () use ($borrower, $amount) {
      $loan = new Loan([
        'borrower_id' => $borrower->id,
        'amount' => $amount,
        'balance' => $amount,
        'disclosure_received_by' => $borrower->name
      ]);
      $loan->save();

      $loanSetting = new LoanSetting([
        'loan_id' => $loan->id,
        'is_automatic_penalty' => true,
        'is_penalty_percentage' => true
      ]);
      $loanSetting->save();

      return $loan;
    });
  }

  public function submitLoanApplication(Loan $loan): BorrowerApplication
  {
    return DB::transaction(function () use ($loan) {
      $existingApplication = BorrowerApplication::where('loan_id', $loan->id)
        ->where('state', '!=', BorrowerApplicationState::REJECTED)
        ->first();

      if ($existingApplication) {
        throw new LoanApplicationException('Loan already has an existing application.');
      }

      $application = BorrowerApplication::firstOrNew([
        'loan_id' => $loan->id,
        'requested_amount' => $loan->amount
      ]);

      $application->state = $existingApplication
        ? BorrowerApplicationState::FOR_APPROVAL()
        : BorrowerApplicationState::IN_PROGRESS();

      $application->save();

      return $application;
    });
  }

  public function updateLoanApplication(
    BorrowerApplication $borrowerApplication,
    string $attributeName,
    $attributeValue
  ) {
    return DB::transaction(function () use ($borrowerApplication, $attributeName, $attributeValue) {
      if (!$borrowerApplication->hasAttribute($attributeName)) {
        throw new LoanApplicationException('Invalid borrower application attribute.');
      }
      $borrowerApplication->{$attributeName} = $attributeValue;
      $borrowerApplication->save();

      return $borrowerApplication;
    });
  }

  public function generateAmortizations(
    Loan $loan,
    float $principalAmount,
    float $interest,
    float $vatPercentage,
    RepaymentFrequencyEnum $repaymentFrequency,
    string $firstDueDate,
    string $interestMethod,
    string $terms,
    string $termsType
  ) {
    $amortizationScheduleService = new AmortizationScheduleService();

    $amortizations = $amortizationScheduleService->generateAmortizationSchedule(
      $principalAmount,
      $interestMethod,
      $interest,
      $firstDueDate,
      $terms,
      $repaymentFrequency,
      $vatPercentage
    );

    $loan->amortizationSchedules()->delete();
    $loan->collectionTransactions()->delete();

    $totalInterest = 0;
    $totalVat = 0;
    foreach ($amortizations['amortizationSchedules'] as $schedule) {
      $date = strtotime($schedule['due_date']);
      $dueDate = date('Y-m-d', $date);

      $amortizationSchedule = new AmortizationSchedule();
      $amortizationSchedule->loan_id = $loan->id;
      $amortizationSchedule->year = date('Y', strtotime($dueDate));
      $amortizationSchedule->month = date('M', strtotime($dueDate));
      $amortizationSchedule->due_date = $dueDate;
      $amortizationSchedule->principal_amount = (float) $schedule['principal_amount'];
      $amortizationSchedule->interest = (float) $schedule['interest'];
      $amortizationSchedule->vat = (float) $schedule['vat'];
      $amortizationSchedule->latest_principal = (float) $schedule['principal_amount'];
      $amortizationSchedule->latest_interest = (float) $schedule['interest'];
      $amortizationSchedule->latest_vat = (float) $schedule['vat'];
      $amortizationSchedule->total_payment = (float) $schedule['total_due'];
      $amortizationSchedule->running_balance = (float) $schedule['running_balance'];
      $amortizationSchedule->save();

      $totalInterest = $totalInterest + (float) $schedule['interest'];
      $totalVat = $totalVat + (float) $schedule['vat'];
    }

    $loan->total_interest = round($totalInterest, 2);
    $loan->total_vat = round($totalVat, 2);
    $loan->total_amount = (float) $amortizations['totalPayments'];
    $loan->terms_type = $termsType;
    $loan->terms = $terms;
    $loan->interest_rate = $interest;
    $loan->interest_method = $interestMethod;
    $loan->repayment_frequency = $repaymentFrequency;
    $loan->vat_percentage = $vatPercentage;
    $loan->number_of_repayments = count($amortizations['amortizationSchedules']);
    $loan->save();

    return $amortizations;
  }

  public function confirmAmortization(Loan $loan)
  {
    DB::transaction(function () use ($loan) {
      $loanProcessingFee = $loan->amount * .01;
      $numberOfTerms = $loan->terms;

      $loanDeduction = new LoanDeduction();
      $loanDeduction->loan_id = $loan->id;
      $loanDeduction->loan_deduction_type = LoanDeductionType::LOAN_PROCESSING;
      $loanDeduction->amount = $loanProcessingFee;
      $loanDeduction->save();

      $loanDeduction = new LoanDeduction();
      $loanDeduction->loan_id = $loan->id;
      $loanDeduction->loan_deduction_type = LoanDeductionType::VAT;
      $loanDeduction->amount = $loanProcessingFee * env('TAX'); // This need link to receivables
      $loanDeduction->save();

      $loanDeduction = new LoanDeduction();
      $loanDeduction->loan_id = $loan->id;
      $loanDeduction->loan_deduction_type = LoanDeductionType::INSURANCE;
      $loanDeduction->amount = $loan->amount / 1000 * 6.14 / 12 * $numberOfTerms;
      $loanDeduction->save();

      $loan->confirmed_amortization = 1;
      $loan->balance = $loan->amount;
      $loan->net_proceeds = $loan->amount - $loan->total_deduction_amount;
      $loan->save();

      foreach ($loan->amortizationSchedules as $amortizationSchedule) {
        $this->collectionTransaction(
          $amortizationSchedule,
          $amortizationSchedule->loan->borrower->customer,
          CollectionTransactionType::ADD(),
          (float) $amortizationSchedule->total_payment
        );
      }
    });
  }

  public function makePayment(
    CollectionTransaction $collectionTransaction,
    float $principalAmount,
    float $interestAmount
  ) {
    $payment = new Payment();
    $payment->payment_type = PaymentType::CASH;

    $inputAmount = $payment->amount ? $payment->amount : 0;
    $balance = $collectionTransaction->balance;

    $loan = $collectionTransaction->loan;
    $vatAmount = $interestAmount * $loan->vat_percentage;
    $totalPrincipalPayment = (float)CollectionTransaction::where('loan_id', $loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
    $totalInterestPayment = (float)CollectionTransaction::where('loan_id', $loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
    $totalVatPayment = (float)CollectionTransaction::where('loan_id', $loan->id)
      ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');

    $principalBalance = $loan->amount - $totalPrincipalPayment;
    $interestBalance = $loan->total_interest - $totalInterestPayment;
    $vatBalance = $loan->total_vat - $totalVatPayment;

    $principalDifference = 0;
    $interestDifference = 0;
    $vatDifference = 0;

    if ($nextCT = CollectionTransaction::where('loan_id', $collectionTransaction->loan_id)
      ->where('due_date_at', '>', $collectionTransaction->due_date_at)
      ->where('source_type', AmortizationSchedule::class)
      ->whereNotNull('due_date_at')
      ->orderBy('due_date_at')
      ->first()
    ) {
      if ($principalAmount > $collectionTransaction->principal_balance) {
        $principalDifference = $principalAmount - $collectionTransaction->principal_balance;
        $nextCT->balance -= $principalDifference;
        $nextCT->principal_balance -= $principalDifference;
        $nextCT->save();
      }

      if ($interestAmount > $collectionTransaction->interest_balance) {
        $interestDifference = $interestAmount - $collectionTransaction->interest_balance;
        $nextCT->balance -= $interestDifference;
        $nextCT->interest_balance -= $interestDifference;
        $nextCT->save();
      }

      if ($vatAmount > $collectionTransaction->vat_balance) {
        $vatDifference = $vatAmount - $collectionTransaction->vat_balance;
        $nextCT->balance -= $vatDifference;
        $nextCT->vat_balance -= $vatDifference;
        $nextCT->save();
      }
    }

    $payment->amount = $inputAmount;
    if ($payment->amount >= $balance) {
      $payment->amount = $balance;
      $payment->is_full = true;
    }

    $transactionCode = $collectionTransaction->source_id . rand(1, 999999) . time() . auth()->user()->id;

    try {
      DB::beginTransaction();
      $principalBalanceAfterPayment = $principalBalance - $principalAmount;
      $interestBalanceAfterPayment = $interestBalance - $interestAmount;
      $vatBalanceAfterPayment = $vatBalance - $vatAmount;

      $amortizationDueDate = $collectionTransaction->amortizationSchedule()
        ->select('due_date')->pluck('due_date')->first();

      if ($principalAmount > 0) {
        $this->makeRepayment(
          $collectionTransaction,
          $loan,
          PaymentAmountType::LENDING_LOAN_PRINCIPAL,
          $transactionCode,
          [
            'date' => $amortizationDueDate,
            'amount' => $principalAmount,
            'payment_type' => $payment->payment_type,
            'user_id' => auth()->user()->id,
            'principal_balance' => $principalBalanceAfterPayment,
            'interest_balance' => $interestBalanceAfterPayment,
            'vat_balance' => $vatBalanceAfterPayment
          ]
        );
      }

      if ($interestAmount > 0) {
        $this->makeRepayment(
          $collectionTransaction,
          $loan,
          PaymentAmountType::LENDING_LOAN_INTEREST,
          $transactionCode,
          [
            'date' => $amortizationDueDate,
            'amount' => $interestAmount,
            'payment_type' => $payment->payment_type,
            'user_id' => auth()->user()->id,
            'principal_balance' => $principalBalanceAfterPayment,
            'interest_balance' => $interestBalanceAfterPayment,
            'vat_balance' => $vatBalanceAfterPayment
          ]
        );
      }

      if ($vatAmount > 0) {
        $this->makeRepayment(
          $collectionTransaction,
          $loan,
          PaymentAmountType::LENDING_LOAN_VAT,
          $transactionCode,
          [
            'date' => $amortizationDueDate,
            'amount' => $vatAmount,
            'payment_type' => $payment->payment_type,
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

      $receiptLoanBalance = new ReceiptLoanBalance();
      $receiptLoanBalance->collection_transaction_id = $collectionTransaction->id;
      $receiptLoanBalance->loan_id = $loan->id;
      $receiptLoanBalance->reference = $references;
      $receiptLoanBalance->transaction_code = $transactionCode;
      $receiptLoanBalance->principal_amount = $principalAmount ?? 0;
      $receiptLoanBalance->interest_amount = $interestAmount ?? 0;
      $receiptLoanBalance->vat_amount = $vatAmount ?? 0;
      $receiptLoanBalance->penalty_amount = 0.00;
      $receiptLoanBalance->principal_balance = max(0, $loan->amount - $totalPrincipalPayment);
      $receiptLoanBalance->interest_balance = max(0, $loan->total_interest - $totalInterestPayment);
      $receiptLoanBalance->vat_balance =  max(0, $loan->total_vat - $totalVatPayment);
      $receiptLoanBalance->penalty_balance = 0.00;
      $receiptLoanBalance->save();

      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }

  public function createFullyPaidLoan(
    Borrower $borrower,
    float $amount,
    float $interest,
    float $vatPercentage,
    string $interestMethod,
    string $firstDueDate,
    string $terms,
    string $termsType,
    RepaymentFrequencyEnum $repaymentFrequency
  ) {
    try {
      DB::beginTransaction();

      $loan = $this->createLoan($borrower, $amount);
      $borrowerApplication = $this->submitLoanApplication($loan);

      $defaultAttrs = [
        'is_requirement_submitted' => true,
        'is_requirement_reviewed' => true,
        'is_recommended' => true,
        'recommended_amount' => $amount,
        'recommendation_message' => null,
        'state' => BorrowerApplicationState::APPROVED,
        'approved_amount' => $amount,
        'released_date' => Carbon::today()->format('Y-m-d'),
        'received_date' => Carbon::today()->format('Y-m-d'),
      ];

      foreach ($defaultAttrs as $attributeName => $attributeValue) {
        $this->updateLoanApplication($borrowerApplication, $attributeName, $attributeValue);
      }

      $loansCount = $borrower->loans()->count();
      $loanNo = 'LN' . str_pad($loansCount, 2, '0', STR_PAD_LEFT);
      $loan->loan_number = $loanNo . $borrower->borrower_no;
      $loan->state = LoanState::OPEN;
      $loan->save();

      $this->generateAmortizations(
        $loan,
        $amount,
        $interest,
        $vatPercentage,
        $repaymentFrequency,
        $firstDueDate,
        $interestMethod,
        $terms,
        $termsType
      );

      $this->confirmAmortization($loan);

      foreach ($loan->amortizationSchedules as $amortizationSchedule) {
        $collectionTransaction = $amortizationSchedule->collectionTransactions()
          ->where('source_id', $amortizationSchedule->id)
          ->where('source_type', AmortizationSchedule::class)->first();

        $this->makePayment(
          $collectionTransaction,
          $amortizationSchedule->principal_amount,
          $amortizationSchedule->interest
        );
      }
      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }
}
