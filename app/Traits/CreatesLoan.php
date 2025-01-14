<?php

namespace App\Traits;

use App\Enums\BorrowerApplicationState;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Enums\RepaymentFrequencyEnum;
use App\Exceptions\LoanApplicationException;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Models\LoanSetting;
use App\Services\Lending\AmortizationScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait CreatesLoan
{
  use CollectionTrait;

  public function createLoan(
    Borrower $borrower,
    float $amount,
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
    mixed $attributeValue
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
      $amortizationSchedule->running_balance = (float) $schedule['running_balance'];;
      $amortizationSchedule->save();

      $totalInterest = $totalInterest + (float) $schedule['interest'];
      $totalVat = $totalVat + (float) $schedule['vat'];
    }

    $loan->total_interest = $totalInterest;
    $loan->total_vat = $totalVat;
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
      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }
}
