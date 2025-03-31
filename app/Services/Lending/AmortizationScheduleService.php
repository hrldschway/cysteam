<?php

namespace App\Services\Lending;

use DateTime;
use InvalidArgumentException;
use App\Enums\RepaymentFrequencyEnum;
use App\Helpers\AttributeAccessorHelper;
use Illuminate\Support\Carbon;

class AmortizationScheduleService
{
  public function generateAmortizationSchedule($principalAmount, $interestMethod, $interestRate, $firstDueDate, $term, $repaymentFrequency, $vatPercentage)
  {
    $totalPayments = $term * $this->getPaymentsPerTerm($repaymentFrequency, $firstDueDate);

    $amortizationDates = $this->generateAmortizationDates($firstDueDate, $totalPayments, $repaymentFrequency);

    $vat = (float)$vatPercentage;

    $totalInterest = ((float)$principalAmount * (float)($interestRate / 100)) * $term;
    $totalVat = (float)((($principalAmount * ($interestRate / 100)) * $term) * $vat);

    return [
      "principalAmount" => (float)$principalAmount,
      "totalInterest" => $totalInterest,
      "totalVat" => $totalVat,
      "totalPayments" => (float)$principalAmount + $totalInterest + $totalVat,
      "amortizationSchedules" => $this->calculateAmortizationSchedule($principalAmount, $term, $interestMethod, $interestRate, $amortizationDates, $repaymentFrequency, $vat),
    ];
  }

  private function getPaymentsPerTerm($repaymentFrequency, $firstDueDate)
  {
    $daysInMonth = (new DateTime($firstDueDate))->format('t');

    switch ($repaymentFrequency) {
      case RepaymentFrequencyEnum::DAILY:
        return $daysInMonth;
      case RepaymentFrequencyEnum::WEEKLY:
        return 4;
      case RepaymentFrequencyEnum::BIMONTHLY:
        return 2;
      case RepaymentFrequencyEnum::MONTHLY:
        return 1;
      default:
        throw new InvalidArgumentException("Invalid repayment frequency.");
    }
  }

  /**
   * Generate amortization dates with special handling when start date falls on the 30th, especially in February.
   *
   * @param string $startDate             Start date (e.g., '2025-01-30')
   * @param int    $totalPayments         Number of payment terms
   * @param string $frequency             One of RepaymentFrequencyEnum values
   * @param string $dateFormat            Desired output format (default: Y-m-d)
   * @return array                        List of formatted amortization dates
   * @throws InvalidArgumentException     For unsupported frequency
   */
  function generateAmortizationDates($startDate, int $totalPayments, string $frequency, string $dateFormat = 'Y-m-d'): array
  {
    $dates = [];
    $start = Carbon::parse($startDate);
    $day = $start->day;
    $is30th = $day === 30;

    // Handle bi-monthly payments (twice a month) differently
    if ($frequency === RepaymentFrequencyEnum::BIMONTHLY) {
      $currentDate = $start->copy();
      $isFirstHalf = $day <= 15;
      
      // First payment is always the start date
      $dates[] = $currentDate->format($dateFormat);
      
      // Special handling if start date is exactly on the 15th
      $isExactly15th = $day === 15;
      
      // Calculate remaining payments
      for ($i = 1; $i < $totalPayments; $i++) {
        $currentDate = $start->copy();
        
        // Determine which point in the cycle we're at
        $cyclePosition = $i % 2;  // 1 = first position after start, 0 = second position after start
        $monthOffset = floor($i / 2);  // How many full months to advance
        
        if ($isFirstHalf) {
          if ($isExactly15th) {
            // If we started on the 15th:
            // Next is end of same month, then 15th of next month, then end of next month, etc.
            if ($cyclePosition === 1) {
              // First position: end of the start month + monthOffset
              $currentDate->addMonths($monthOffset)->endOfMonth();
            } else {
              // Second position: 15th of the next month + monthOffset
              $currentDate->addMonths($monthOffset + 1)->day(15);
            }
          } else {
            // If we started between 1st-14th:
            // Next is 15th of same month, then end of month, then 15th of next month, etc.
            if ($cyclePosition === 1) {
              // First position: 15th of the start month + monthOffset
              $currentDate->addMonths($monthOffset)->day(15);
            } else {
              // Second position: end of the start month + monthOffset
              $currentDate->addMonths($monthOffset)->endOfMonth();
            }
          }
        } else {
          // If we started in second half (16-31):
          // Next is end of same month, then 15th of next month, etc.
          if ($cyclePosition === 1) {
            // First position: end of the start month + monthOffset
            $currentDate->addMonths($monthOffset)->endOfMonth();
          } else {
            // Second position: 15th of the next month + monthOffset
            $currentDate->addMonths($monthOffset + 1)->day(15);
          }
        }
        
        $dates[] = $currentDate->format($dateFormat);
      }
      
      return $dates;
    }

    // Original implementation for other frequencies
    for ($i = 0; $i < $totalPayments; $i++) {
      $date = $start->copy();

      switch ($frequency) {
        case RepaymentFrequencyEnum::DAILY:
          $date->addDays($i);
          break;

        case RepaymentFrequencyEnum::WEEKLY:
          $date->addWeeks($i);
          break;

        case RepaymentFrequencyEnum::MONTHLY:
          $date->addMonthsNoOverflow($i);

          if ($is30th) {
            $daysInMonth = $date->daysInMonth;
            if ($daysInMonth >= 30) {
              $date->day = 30;
            } else {
              $date->day = $daysInMonth;
            }
          }
          break;

        default:
          throw new InvalidArgumentException("Unsupported repayment frequency: $frequency");
      }

      $dates[] = $date->format($dateFormat);
    }

    return $dates;
  }

  private function calculateAmortizationSchedule($principalAmount, $term, $interestMethod, $interestRate, $amortizationDates, $repaymentFrequency, $vat = 0)
  {
    $amortizationSchedule = [];
    $runningBalance = $principalAmount;
    $vat = (float)$vat;
    $numPayments = count($amortizationDates);

    $interestRateDecimal = $interestRate / 100;
    $expectedTotalInterest = 0;
    $expectedTotalVat = 0;

    $perPrincipal = round(AttributeAccessorHelper::divnum($principalAmount, $numPayments), 2);
    $perInterest = 0;
    if ($interestMethod === 'Flat Rate' || $interestMethod === 'Flat Interest') {
      $expectedTotalInterest = ($principalAmount * $interestRateDecimal) * $term;
      $perInterest = round($expectedTotalInterest / $numPayments, 2);
      $expectedTotalVat = round($expectedTotalInterest * $vat, 2);
    }

    $totalPrincipalAllocated = 0;
    $totalInterestAllocated = 0;
    $totalVatAllocated = 0;

    foreach ($amortizationDates as $key => $dueDate) {
      $isLast = ($key === $numPayments - 1);

      $principal = $perPrincipal;
      $interest = $perInterest;

      if ($interestMethod === 'Diminishing Balance') {
        $interest = round($runningBalance * $interestRateDecimal, 2);
      }

      $vatAmount = round($interest * $vat, 2);

      if ($isLast) {
        $principal = round($principalAmount - $totalPrincipalAllocated, 2);
        if ($interestMethod === 'Flat Rate' || $interestMethod === 'Flat Interest') {
          $interest = round($expectedTotalInterest - $totalInterestAllocated, 2);
          $vatAmount = round($expectedTotalVat - $totalVatAllocated, 2);
        } else {
          $vatAmount = round(($interest * $vat), 2);
        }
      }

      $totalPayment = round($principal + $interest + $vatAmount, 2);
      $runningBalance = round($runningBalance - $principal, 2);

      $totalPrincipalAllocated += $principal;
      $totalInterestAllocated += $interest;
      $totalVatAllocated += $vatAmount;

      $amortizationSchedule[] = [
        'due_date' => $dueDate,
        'total_due' => $totalPayment,
        'principal_amount' => $principal,
        'interest' => $interest,
        'vat' => $vatAmount,
        'running_balance' => max($runningBalance, 0),
      ];

      if ($runningBalance <= 0) break;
    }

    return $amortizationSchedule;
  }
}
