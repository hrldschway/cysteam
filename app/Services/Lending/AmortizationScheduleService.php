<?php

namespace App\Services\Lending;

use DateInterval;
use DatePeriod;
use DateTime;
use Exception;
use InvalidArgumentException;
use App\Enums\RepaymentFrequencyEnum;
use App\Helpers\AttributeAccessorHelper;

class AmortizationScheduleService
{

	public function generateAmortizationSchedule($principalAmount, $interestRate, $firstDueDate, $term, $repaymentFrequency)
	{
		$totalPayments = $term * $this->getPaymentsPerTerm($repaymentFrequency);
		$amortizationDates = $this->getAmortizationDates($firstDueDate, $totalPayments, $repaymentFrequency);
		$vat = (float) env('TAX');

		$totalInterest = ((float) $principalAmount * (float) ($interestRate / 100)) * $term;
		$totalVat = (float) ((($principalAmount * ($interestRate / 100)) * $term) * $vat);

		return [
			"principalAmount" => (float) $principalAmount,
			"totalInterest" => $totalInterest,
			"totalVat" => $totalVat,
			"totalPayments" => (float) $principalAmount + $totalInterest + $totalVat,
			"amortizationSchedules" => $this->calculateAmortizationSchedule($principalAmount, $term, $interestRate, $amortizationDates, $repaymentFrequency)
		];
	}

	private function getPaymentsPerTerm($repaymentFrequency)
	{
		switch ($repaymentFrequency) {
			case RepaymentFrequencyEnum::DAILY:
				return 30;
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

		$paymentsPerTerm = $this->getPaymentsPerTerm($repaymentFrequency);
		$interval = $this->getInterval($repaymentFrequency);

		$currentDate = new DateTime($start);
		$currentMonth = $currentDate->format('Y-m');

		// Use loop to store date into array
		for ($i = 0; $i < $totalPayments; $i++) {
			$month = $currentDate->format('Y-m');

			if ($month !== $currentMonth) {
				$currentMonth = $month;
			}

			// Disabled group by month
			// if (!isset($array[$currentMonth])) {
			// 	$array[$currentMonth] = [];
			// }
			// $array[$currentMonth][] = $currentDate->format($format);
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

	private function calculateAmortizationSchedule($principalAmount, $term, $interestRate, $amortizationDates, $repaymentFrequency)
	{
		$amortizationSchedule = [];
		$runningBalance = $principalAmount;
		$interestRateDecimal = $interestRate / 100;
		$vat = (float) env('TAX');

		$amortizationSchedulePrincipalAmount = AttributeAccessorHelper::divnum($principalAmount, $term);
		$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal) * $term;

		if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
			$amortizationScheduleInterest = ($principalAmount * $interestRateDecimal);
		}
		if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
			$amortizationSchedulePrincipalAmount = $principalAmount / count($amortizationDates);
			$amortizationScheduleInterest = $amortizationScheduleInterest / count($amortizationDates);
		}

		foreach ($amortizationDates as $due_date) {
			$tempVat = $amortizationScheduleInterest * $vat;

			$totalPaymentAmount = $amortizationSchedulePrincipalAmount + $amortizationScheduleInterest + $vat;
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

		return $amortizationSchedule;
	}
}
