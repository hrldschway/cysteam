<?php

namespace App\Http\Controllers;

use App\Enums\WorkingStatus;
use App\Http\Requests\BorrowerRequest;
use App\Models\Borrower;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use DatePeriod;
use DateInterval;
use DateTime;
use App\Enums\RepaymentFrequencyEnum;

class BorrowerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('borrower.index'); 
    }

    public function show(Borrower $borrower)
    {
        return view('borrower.show', compact('borrower'));
    }

    public function edit(Borrower $borrower)
    {
        $customers = Customer::all();

        $workingStatuses = WorkingStatus::getValues();

        return view('borrower.edit', compact('borrower','customers', 'workingStatuses'));
    }

    public function update(BorrowerRequest $request, Borrower $borrower)
    {
        $borrower->fill($request->validated());
        
        $borrower->save();

        return redirect()->route('borrowers.show', compact('borrower'))->withStatus('Borrower was updated!');
    }

	public function borrowerApplications()
	{
		return view('borrower.borrower_application.borrower_application');
	}

	public function generateAmortizations(Request $request) {
		// Principal
		$principalAmount = 1000000;

		// Interest
		$loanInterest = 2; // by %

		// Repayment
		$firstDueDate = '2022-11-10';
		$termsText = 'Months'; // Months | Years
		$terms = 1;
		$repaymentFrequency = RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly
		
		$amortizations = $this->getAmortizationSchedules($firstDueDate, $principalAmount, $termsText, $terms, $loanInterest, $repaymentFrequency);
		
		echo json_encode($amortizations);
	}

	private function getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency) {
		$lasttDueDate = date('Y-m-d', strtotime($firstDueDate . " + $terms months"));

		if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
			$schedules = $this->getMonthlyAmortizationDates($terms, $firstDueDate);
		}elseif ($repaymentFrequency === RepaymentFrequencyEnum::BIMONTHLY) {
			$schedules = $this->getBiMonthlyAmortizationDates($terms, $firstDueDate);
		}else{
			$schedules = $this->getAmortizationDates($firstDueDate, $lasttDueDate, $repaymentFrequency);
		}
		
		return $schedules;
	}

	private function getBiMonthlyAmortizationDates($terms, $firstDueDAte) {
		$dueDate = $firstDueDAte;
		$amortizationSchedule = [];
		for ($x = 1; $x <= $terms; $x++) {
			$dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
			$todayStamp = strtotime($dueDate);
			$numOfDays = date('t', $todayStamp);
			$base = strtotime('+'.$numOfDays.' days', strtotime(date('Y-m-01', $todayStamp)));
			$day15 = date('Y-m-15', $base);
			$day30 = date('Y-m-'.min(date('t', $base), 30), $base);

			$amortizationSchedule[] = $day15;
			$amortizationSchedule[] = $day30;
		}

		return $amortizationSchedule;
	}

	private function getMonthlyAmortizationDates($terms, $firstDueDAte) {
		$dueDate = $firstDueDAte;
		$amortizationSchedule = [];

		$amortizationSchedule[] = $dueDate;
		for ($x = 1; $x < $terms; $x++) {
			$dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
			$amortizationSchedule[] = $dueDate;
		}

		return $amortizationSchedule;
	}

	// Function to get all the dates in given range
	private function getAmortizationDates($start, $end, $repaymentFrequency, $format = 'Y-m-d') {
		// Declare an empty array
		$array = [];
		
		switch($repaymentFrequency){
			case RepaymentFrequencyEnum::WEEKLY:
				$period = "P1W";
				break;
			default:
				$period = "P1D";
				break;
		}

		// Variable that store the date interval
		// D = Daily
		// W = Weekly
		// M = Monthly
		$interval = new DateInterval($period);
	
		$realEnd = new DateTime($end);
		$realEnd->add($interval);
	
		$period = new DatePeriod(new DateTime($start), $interval, $realEnd);
	
		// Use loop to store date into array
		foreach($period as $date) {                 
			$array[] = $date->format($format); 
		}

		// Return the array elements
		return $array;
	}

	private function getAmortizationSchedules($firstDueDate, $principalAmount, $termsText, $terms, $loanInterest, $repaymentFrequency) {
		$amortizationScheduleDates = $this->getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency);
		$numberOfRepayments = count($amortizationScheduleDates);

		$totalInterest = ($principalAmount * ($loanInterest/100)) * $terms;
		$totalVat = $totalInterest * 0.12; // Tax
		$totalAmount = $principalAmount + $totalInterest + $totalVat;

		$amortizations = [];
		if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
			$principal = $principalAmount / $numberOfRepayments;
		}else{
			$principal = $principalAmount / $terms;
		}
		
		$interest = $principalAmount * ($loanInterest/100);
		$vat = $interest * 0.12; // Tax

		$dueAmount =number_format((float)($principal + $interest + $vat), 2,  '.', '');

		$runningBalance = $principalAmount;
		foreach($amortizationScheduleDates as $amortizationScheduleDate) {
			$runningBalance = number_format((float)$runningBalance - $principal, 2,  '.', '');
			$amortizations[] = [
				"year" => date('Y', strtotime($amortizationScheduleDate)),
				"month" => date('M', strtotime($amortizationScheduleDate)),
				"dueDate" => $amortizationScheduleDate,
				"principalAmount" => number_format((float)$principal, 3,  '.', ''),
				"interest" => $interest,
				"vat" => $vat,
				"totalDue" => $dueAmount,
				"runningBalance" => number_format((float)$runningBalance, 2,  '.', ''),
			];
		}

		$loan = [
			"principalAmount" => $principalAmount,
			"totalInterest" => $totalInterest,
			"totalVatAmount" => $totalVat,
			"totalAmount" => $totalAmount,
			"termsText" => $termsText,
			"terms" => $terms,
			"repaymentFrequency" => $repaymentFrequency,
			"numberOfRepayments" => $numberOfRepayments,
			"amortizations" => $amortizations
		];

		return $loan;
	}

	public function createCollateral(Borrower $borrower)
	{
		return view('borrower.collaterals.collateral_create', compact('borrower'));
	}
}
