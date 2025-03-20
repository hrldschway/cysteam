<?php

namespace App\Services\Lending;

use DateInterval;
use DateTime;
use InvalidArgumentException;
use App\Enums\RepaymentFrequencyEnum;
use App\Helpers\AttributeAccessorHelper;

class AmortizationScheduleService
{
    public function generateAmortizationSchedule($principalAmount, $interestMethod, $interestRate, $firstDueDate, $term, $repaymentFrequency, $vatPercentage)
    {
        $totalPayments = $term * $this->getPaymentsPerTerm($repaymentFrequency, $firstDueDate);

        $amortizationDates = $this->getAmortizationDates($firstDueDate, $totalPayments, $repaymentFrequency);
		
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

    private function getAmortizationDates($start, $totalPayments, $repaymentFrequency, $format = 'Y-m-d')
    {
        // Declare an empty array
        $array = [];

        $paymentsPerTerm = $this->getPaymentsPerTerm($repaymentFrequency, $start);
        $interval = $this->getInterval($repaymentFrequency);
        $currentDate = new DateTime($start);
        $orginalDay = $currentDate->format('j');
        $currentMonth = $currentDate->format('Y-m');

        // Use loop to store date into array

        if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
            for ($i = 0; $i < $totalPayments; $i++) {
                $month = $currentDate->format('Y-m');

                if ($month !== $currentMonth) {
                    $currentMonth = $month;
                }

                $array[] = $currentDate->format($format);

                // Increment the current date
                $currentDate->add($interval);

                // If we're not on the last payment, adjust the date for non-monthly frequencies
                if ($i < $totalPayments - 1 && $repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
                    $remainingPayments = $totalPayments - $i - 1;
                    $daysToAdd = $remainingPayments * $interval->days / $paymentsPerTerm;
                    $currentDate->add(new DateInterval("P{$daysToAdd}D"));
                }
            }
        } else {
            for ($i = 0; $i < $totalPayments; $i++) {
                $array[] = $currentDate->format($format);

                // Get the current day of the month
                $currentDay = $currentDate->format('j');

                // Increment the current date
                $currentDate->add($interval);

                if ($orginalDay > 28 && $currentDate->format('j') < $currentDay) {
                    $currentDate->modify('last day of previous month');
                } else {
                    $currentDate->setDate($currentDate->format('Y'), $currentDate->format('m'), $orginalDay);
                }
            }
        }

        // Return the array elements
        return $array;
    }

    private function getInterval($repaymentFrequency)
    {
        switch ($repaymentFrequency) {
            case RepaymentFrequencyEnum::DAILY:
                return new DateInterval('P1D');
            case RepaymentFrequencyEnum::WEEKLY:
                return new DateInterval('P1W');
            case RepaymentFrequencyEnum::BIMONTHLY:
                return new DateInterval('P15D');
            case RepaymentFrequencyEnum::MONTHLY:
                return new DateInterval('P1M');
            default:
                throw new InvalidArgumentException("Invalid repayment frequency.");
        }
    }

    private function calculateAmortizationSchedule($principalAmount, $term, $interestMethod, $interestRate, $amortizationDates, $repaymentFrequency, $vat = 0)
    {
		
		$amortizationSchedule = [];
		$runningBalance = $principalAmount;
		$vat = (float)$vat;

		if ($interestMethod === 'Flat Rate' || $interestMethod === 'Flat Interest') {
			$interestRateDecimal = $interestRate / 100;
	
			$amortizationSchedulePrincipalAmount = AttributeAccessorHelper::divnum($principalAmount, $term);
			$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal) * $term;
	
			if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
				$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal);
			}
			if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
				$amortizationSchedulePrincipalAmount = $principalAmount / count($amortizationDates);
				$amortizationScheduleInterest = $amortizationScheduleInterest / count($amortizationDates);
			}
	
			foreach ($amortizationDates as $key => $due_date) {
				$tempVat = $amortizationScheduleInterest * $vat;
				
				// Adjust final payment to exactly zero out the loan
				if ($key === count($amortizationDates) - 1 && $runningBalance < $amortizationSchedulePrincipalAmount) {
					$amortizationSchedulePrincipalAmount = $runningBalance;
				}
	
				$totalPaymentAmount = $amortizationSchedulePrincipalAmount + $amortizationScheduleInterest + $tempVat;
				$runningBalance -= $amortizationSchedulePrincipalAmount;
	
				$amortizationSchedule[] = [
					'due_date' => $due_date,
					'total_due' => round($totalPaymentAmount, 2),
					'principal_amount' => round($amortizationSchedulePrincipalAmount, 2),
					'interest' => round($amortizationScheduleInterest, 2),
					'vat' => round($tempVat, 2),
					'running_balance' => round($runningBalance, 2),
				];
	
				if ($runningBalance <= 0) {
					break;
				}
			}
		}else if ($interestMethod === 'Diminishing Balance') {
			$interestRateDecimal = $interestRate / 100;
	
			$amortizationSchedulePrincipalAmount = AttributeAccessorHelper::divnum($principalAmount, $term);
			$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal) * $term;
	
			if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
				$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal);
			}
			if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
				$amortizationSchedulePrincipalAmount = $principalAmount / count($amortizationDates);
			}
	
			foreach ($amortizationDates as $key => $due_date) {
				// Adjust final payment to exactly zero out the loan
				if ($key === count($amortizationDates) - 1 && $runningBalance < $amortizationSchedulePrincipalAmount) {
					$amortizationSchedulePrincipalAmount = $runningBalance;
				}

				$amortizationScheduleInterest = $runningBalance * $interestRateDecimal;
				$tempVat = $amortizationScheduleInterest * $vat;
				$totalPaymentAmount = $amortizationSchedulePrincipalAmount + $amortizationScheduleInterest + $tempVat;
				$runningBalance -= $amortizationSchedulePrincipalAmount;
	
				$amortizationSchedule[] = [
					'due_date' => $due_date,
					'total_due' => round($totalPaymentAmount, 2),
					'principal_amount' => round($amortizationSchedulePrincipalAmount, 2),
					'interest' => round($amortizationScheduleInterest, 2),
					'vat' => round($tempVat, 2),
					'running_balance' => round($runningBalance, 2),
				];
	
				if ($runningBalance <= 0) {
					break;
				}
			}
			}
        return $amortizationSchedule;
    }
}
