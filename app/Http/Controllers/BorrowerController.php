<?php

namespace App\Http\Controllers;

use App\Enums\WorkingStatus;
use App\Http\Requests\BorrowerRequest;
use App\Models\Borrower;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\AmortizationSchedule;
use Illuminate\Http\Request;
use DatePeriod;
use DateInterval;
use DateTime;
use App\Enums\RepaymentFrequencyEnum;
use Illuminate\Support\Facades\DB;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanDeductionType;
use App\Traits\CollectionTrait;
use App\Exports\BorrowerApplicationExport;
use App\Exports\BorrowerExport;
use App\Exports\Borrowers\BorrowerLoanExport;
use App\Models\BankTransaction;
use App\Models\CollectionTransaction;
use App\Models\LoanDeduction;
use App\Models\LoanPenalty;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Lending\AmortizationScheduleService;

class BorrowerController extends Controller
{
	use CollectionTrait;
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
		$totalLoanPenaltiesAmount = CollectionTransaction::where('source_type', LoanPenalty::class)
			->where('extra_parameter', $borrower->id)->sum('amount');

		$borrowerBankTransactionsCount = BankTransaction::whereHas('bank', function ($query) use ($borrower) {
			$query->where('borrower_id', $borrower->id);
		})->count();

		return view('borrower.show', compact('borrower', 'totalLoanPenaltiesAmount', 'borrowerBankTransactionsCount'));
	}

	public function edit(Borrower $borrower)
	{
		$customers = Customer::all();

		$workingStatuses = WorkingStatus::getValues();

		return view('borrower.edit', compact('borrower', 'customers', 'workingStatuses'));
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

	public function exportBorrowerApplications(Request $request)
	{
		return Excel::download(
			(new BorrowerApplicationExport),
			Carbon::today()->format('Y-m-d') . '-borrower-applications.xlsx'
		);
	}

	public function generateAmortizations(Borrower $borrower, Loan $loan, Request $request)
	{
		$amortizationScheduleService = new AmortizationScheduleService();
		$principalAmount = $request->principalAmount;
		$interestRate = $request->interest;
		$firstDueDate = $request->firstDueDate;
		$term = $request->terms;
		$repaymentFrequency = $request->repaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

		$amortizations = $amortizationScheduleService->generateAmortizationSchedule($principalAmount, $interestRate, $firstDueDate, $term, $repaymentFrequency);

		$loan->amortizationSchedules()->delete();

		foreach($amortizations['amortizationSchedules'] as $schedule) {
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
			$amortizationSchedule->total_payment = (float) $schedule['total_due'];
			$amortizationSchedule->running_balance = (float) $schedule['running_balance'];;
			$amortizationSchedule->save();
		}

		$loan->total_interest = (float) $amortizations['totalInterest'];
		$loan->total_vat = (float) $amortizations['totalVat'];
		$loan->total_amount =(float) $amortizations['totalPayments'];
		$loan->terms_type = $request->termsType;
		$loan->terms = $term;
		$loan->repayment_frequency = $repaymentFrequency;
		$loan->number_of_repayments = count($amortizations['amortizationSchedules']);
		$loan->save();

		return json_encode($amortizations);
	}

	public function confirmedAmortizations(Borrower $borrower, Loan $loan, Request $request)
	{
		DB::transaction(function () use ($loan) { // Start the transaction 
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
				$this->collectionTransaction($amortizationSchedule, $amortizationSchedule->loan->borrower->customer, CollectionTransactionType::ADD(), (float) $amortizationSchedule->total_payment);
			}
		}); // End transaction
	}

	public function export()
	{
		return new BorrowerExport();
	}

	public function exportBorrowerLoans()
	{
		return new BorrowerLoanExport();
	}

	public function borrowerLoanFiles(Borrower $borrower)
	{
		return view('borrower.borrower-loanfiles', compact('borrower'));
	}

	public function borrowers(Request $request)
	{
		$customers = Customer::whereHas('borrower');

		$customers->select('id')->selectRaw('name as text');

		if ($request->search) {
			$customers->where('name', 'LIKE', '%' . $request->search . '%')
				->orWhere('company', 'LIKE', '%' . $request->search . '%');
		}

		$customers = $customers->paginate(5);

		return response()->json([
			'results' => $customers->items(),
			'hasMorePages' => $customers->hasMorePages()
		]);
	}

	public function customers(Request $request)
	{
		$customers = Customer::whereNotNull('name');

		$customers->select('id')->selectRaw('name as text');

		if ($request->search) {
			$customers->where('name', 'LIKE', '%' . $request->search . '%')
				->orWhere('company', 'LIKE', '%' . $request->search . '%');
		}

		$customers = $customers->paginate(5);

		return response()->json([
			'results' => $customers->items(),
			'hasMorePages' => $customers->hasMorePages()
		]);
	}

	public function borrowerBankTransactions(Borrower $borrower)
	{
		return view('borrower.borrower_bank_transaction.borrower_bank_transactions', compact('borrower'));
	}
}

// <?php

// namespace App\Http\Controllers;

// use App\Enums\WorkingStatus;
// use App\Http\Requests\BorrowerRequest;
// use App\Models\Borrower;
// use App\Models\Customer;
// use App\Models\Loan;
// use App\Models\AmortizationSchedule;
// use Illuminate\Http\Request;
// use DatePeriod;
// use DateInterval;
// use DateTime;
// use App\Enums\RepaymentFrequencyEnum;
// use Illuminate\Support\Facades\DB;
// use App\Enums\CollectionTransactionType;
// use App\Enums\LoanDeductionType;
// use App\Traits\CollectionTrait;
// use App\Exports\BorrowerApplicationExport;
// use App\Exports\BorrowerExport;
// use App\Exports\Borrowers\BorrowerLoanExport;
// use App\Models\BankTransaction;
// use App\Models\CollectionTransaction;
// use App\Models\LoanDeduction;
// use App\Models\LoanPenalty;
// use Illuminate\Support\Carbon;
// use Maatwebsite\Excel\Facades\Excel;

// class BorrowerController extends Controller
// {
// 	use CollectionTrait;
// 	/**
// 	 * Display a listing of the resource.
// 	 *
// 	 * @return \Illuminate\Http\Response
// 	 */
// 	public function index(Request $request)
// 	{
// 		return view('borrower.index');
// 	}

// 	public function show(Borrower $borrower)
// 	{
// 		$totalLoanPenaltiesAmount = CollectionTransaction::where('source_type', LoanPenalty::class)
// 			->where('extra_parameter', $borrower->id)->sum('amount');

// 		$borrowerBankTransactionsCount = BankTransaction::whereHas('bank', function ($query) use ($borrower) {
// 			$query->where('borrower_id', $borrower->id);
// 		})->count();

// 		return view('borrower.show', compact('borrower', 'totalLoanPenaltiesAmount', 'borrowerBankTransactionsCount'));
// 	}

// 	public function edit(Borrower $borrower)
// 	{
// 		$customers = Customer::all();

// 		$workingStatuses = WorkingStatus::getValues();

// 		return view('borrower.edit', compact('borrower', 'customers', 'workingStatuses'));
// 	}

// 	public function update(BorrowerRequest $request, Borrower $borrower)
// 	{
// 		$borrower->fill($request->validated());

// 		$borrower->save();

// 		return redirect()->route('borrowers.show', compact('borrower'))->withStatus('Borrower was updated!');
// 	}

// 	public function borrowerApplications()
// 	{
// 		return view('borrower.borrower_application.borrower_application');
// 	}

// 	public function exportBorrowerApplications(Request $request)
// 	{
// 		return Excel::download(
// 			(new BorrowerApplicationExport),
// 			Carbon::today()->format('Y-m-d') . '-borrower-applications.xlsx'
// 		);
// 	}

// 	public function generateAmortizations(Borrower $borrower, Loan $loan, Request $request)
// 	{
// 		$principalAmount = $request->principalAmount;
// 		$loanInterest = $request->interest;
// 		$firstDueDate = $request->firstDueDate;
// 		$termsType = $request->termsType; // Months | Years
// 		$terms = ($request->termsType == 'Years') ? $request->terms * 12 : $request->terms;
// 		$repaymentFrequency = $request->repaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

// 		$amortizations = $this->getAmortizationSchedules($loan, $firstDueDate, $principalAmount, $termsType, $terms, $loanInterest, $repaymentFrequency);

// 		echo json_encode($amortizations);
// 	}

// 	public function calculatorGenerateAmortizations(Request $request)
// 	{
// 		$principalAmount = $request->principalAmount;
// 		$loanInterest = $request->interest;
// 		$firstDueDate = $request->firstDueDate;
// 		$termsType = $request->termsType; // Months | Years
// 		$terms = ($request->termsType == 'Years') ? $request->terms * 12 : $request->terms;
// 		$repaymentFrequency = $request->repaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

// 		$amortizations = $this->getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $termsType, $terms, $loanInterest, $repaymentFrequency);

// 		echo json_encode($amortizations);
// 	}

// 	public function confirmedAmortizations(Borrower $borrower, Loan $loan, Request $request)
// 	{
// 		DB::transaction(function () use ($loan) { // Start the transaction 
// 			$loanProcessingFee = $loan->amount * .01;
// 			$numberOfTerms = $loan->terms;

// 			$loanDeduction = new LoanDeduction();
// 			$loanDeduction->loan_id = $loan->id;
// 			$loanDeduction->loan_deduction_type = LoanDeductionType::LOAN_PROCESSING;
// 			$loanDeduction->amount = $loanProcessingFee;
// 			$loanDeduction->save();

// 			$loanDeduction = new LoanDeduction();
// 			$loanDeduction->loan_id = $loan->id;
// 			$loanDeduction->loan_deduction_type = LoanDeductionType::VAT;
// 			$loanDeduction->amount = $loanProcessingFee * env('TAX');
// 			$loanDeduction->save();

// 			$loanDeduction = new LoanDeduction();
// 			$loanDeduction->loan_id = $loan->id;
// 			$loanDeduction->loan_deduction_type = LoanDeductionType::INSURANCE;
// 			$loanDeduction->amount = $loan->amount / 1000 * 6.14 / 12 * $numberOfTerms;
// 			$loanDeduction->save();

// 			$loan->confirmed_amortization = 1;
// 			$loan->balance = $loan->amount;
// 			$loan->net_proceeds = $loan->amount - $loan->total_deduction_amount;
// 			$loan->save();

// 			foreach ($loan->amortizationSchedules as $amortizationSchedule) {
// 				$this->collectionTransaction($amortizationSchedule, $amortizationSchedule->loan->borrower->customer, CollectionTransactionType::ADD(), floatVal($amortizationSchedule->total_payment));
// 			}
// 		}); // End transaction
// 	}

// 	private function getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency)
// 	{
// 		$lasttDueDate = date('Y-m-d', strtotime($firstDueDate . " + $terms months"));

// 		if ($repaymentFrequency === RepaymentFrequencyEnum::MONTHLY) {
// 			$schedules = $this->getMonthlyAmortizationDates($terms, $firstDueDate);
// 		} elseif ($repaymentFrequency === RepaymentFrequencyEnum::BIMONTHLY) {
// 			$schedules = $this->getBiMonthlyAmortizationDates($terms, $firstDueDate);
// 		} else {
// 			$schedules = $this->getAmortizationDates($firstDueDate, $lasttDueDate, $repaymentFrequency);
// 		}

// 		return $schedules;
// 	}

// 	private function getBiMonthlyAmortizationDates($terms, $firstDueDAte)
// 	{
// 		$dueDate = $firstDueDAte;
// 		$amortizationSchedule = [];
// 		for ($x = 1; $x <= $terms; $x++) {
// 			$dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
// 			$todayStamp = strtotime($dueDate);
// 			$numOfDays = date('t', $todayStamp);
// 			$base = strtotime('+' . $numOfDays . ' days', strtotime(date('Y-m-01', $todayStamp)));
// 			$day15 = date('Y-m-15', $base);
// 			$day30 = date('Y-m-' . min(date('t', $base), 30), $base);

// 			$amortizationSchedule[] = $day15;
// 			$amortizationSchedule[] = $day30;
// 		}

// 		return $amortizationSchedule;
// 	}

// 	private function getMonthlyAmortizationDates($terms, $firstDueDAte)
// 	{
// 		$dueDate = $firstDueDAte;
// 		$amortizationSchedule = [];

// 		$amortizationSchedule[] = $dueDate;
// 		for ($x = 1; $x < $terms; $x++) {
// 			$dueDate = date('Y-m-d', strtotime($dueDate . " + 1 months"));
// 			$amortizationSchedule[] = $dueDate;
// 		}

// 		return $amortizationSchedule;
// 	}

// 	// Function to get all the dates in given range
// 	private function getAmortizationDates($start, $end, $repaymentFrequency, $format = 'Y-m-d')
// 	{
// 		// Declare an empty array
// 		$array = [];

// 		switch ($repaymentFrequency) {
// 			case RepaymentFrequencyEnum::WEEKLY:
// 				$period = "P1W";
// 				break;
// 			default:
// 				$period = "P1D";
// 				break;
// 		}

// 		// Variable that store the date interval
// 		// D = Daily
// 		// W = Weekly
// 		// M = Monthly
// 		$interval = new DateInterval($period);

// 		$realEnd = new DateTime($end);
// 		$realEnd->add($interval);

// 		$period = new DatePeriod(new DateTime($start), $interval, $realEnd);

// 		// Use loop to store date into array
// 		foreach ($period as $date) {
// 			$array[] = $date->format($format);
// 		}

// 		// Return the array elements
// 		return $array;
// 	}

// 	private function getCalculatorAmortizationSchedules($firstDueDate, $principalAmount, $termsType, $terms, $loanInterest, $repaymentFrequency)
// 	{
// 		$amortizationScheduleDates = $this->getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency);
// 		$numberOfRepayments = count($amortizationScheduleDates);

// 		$runningBalance = $principalAmount;
// 		$totalInterest = ($principalAmount * ($loanInterest / 100)) * $terms;
// 		$totalVat = $totalInterest * 0.12; // Tax
// 		$totalAmount = $principalAmount + $totalInterest + $totalVat;
// 		$interest = $principalAmount * ($loanInterest / 100);
// 		$vat = $interest * 0.12; // Tax
// 		$dueAmount = $principalAmount + $interest + $vat;

// 		$amortizations = [];
// 		if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
// 			$principal = $principalAmount / $numberOfRepayments;
// 		} else {
// 			// Todo: fix computation for daily, weekly, bimonthly
// 			$principal = $principalAmount / $terms;
// 		}

// 		$groupedDateMonths = array();
// 		foreach ($amortizationScheduleDates as $amortizationScheduleDate) {
// 			$month = date('Y-m', strtotime($amortizationScheduleDate));
// 			$groupedDateMonths[$month][] = $amortizationScheduleDate;
// 		}

// 		foreach ($groupedDateMonths as $groupedDateMonth) {
// 			foreach ($groupedDateMonth as $amortizationScheduleDate) {
// 				$runningBalance = number_format((float)$runningBalance - $principal, 2,  '.', '');

// 				$finalInterest = $interest / count($amortizationScheduleDates);
// 				$finalVat = $vat / count($amortizationScheduleDates);
// 				$finalDueAmount = $dueAmount / count($amortizationScheduleDates);

// 				$amortizations[] = [
// 					"dueDate" => $amortizationScheduleDate,
// 					"principalAmount" => number_format($principal, 3,  '.', ','),
// 					"interest" => number_format($finalInterest, 3),
// 					"vat" => number_format($finalVat, 3),
// 					"totalDue" => number_format($finalDueAmount, 3,  '.', ','),
// 					"runningBalance" =>  $runningBalance > 0 ? number_format($runningBalance, 3,  '.', ',') : 0,
// 				];
// 			}
// 		}

// 		$loanObject = [
// 			"principalAmount" => $principalAmount,
// 			"totalInterest" => $totalInterest,
// 			"totalVatAmount" => $totalVat,
// 			"totalAmount" => $totalAmount,
// 			"termsType" => $termsType,
// 			"terms" => $terms,
// 			"repaymentFrequency" => $repaymentFrequency,
// 			"numberOfRepayments" => $numberOfRepayments,
// 			"amortizations" => $amortizations
// 		];

// 		return $loanObject;
// 	}

// 	private function getAmortizationSchedules(Loan $loan, $firstDueDate, $principalAmount, $termsType, $terms, $loanInterest, $repaymentFrequency)
// 	{
// 		$amortizationScheduleDates = $this->getAmortizationScheduleDates($firstDueDate, $terms, $repaymentFrequency);
// 		$numberOfRepayments = count($amortizationScheduleDates);

// 		$runningBalance = $principalAmount;
// 		$totalInterest = ($principalAmount * ($loanInterest / 100)) * $terms;
// 		$totalVat = $totalInterest * 0.12; // Tax
// 		$totalAmount = $principalAmount + $totalInterest + $totalVat;
// 		$interest = $principalAmount * ($loanInterest / 100);
// 		$vat = $interest * 0.12; // Tax
// 		$dueAmount = $principalAmount + $interest + $vat;

// 		$amortizations = [];
// 		if ($repaymentFrequency !== RepaymentFrequencyEnum::MONTHLY) {
// 			$principal = $principalAmount / $numberOfRepayments;
// 		} else {
// 			// Todo: fix computation for daily, weekly, bimonthly
// 			$principal = $principalAmount / $terms;
// 		}

// 		$groupedDateMonths = array();
// 		foreach ($amortizationScheduleDates as $amortizationScheduleDate) {
// 			$month = date('Y-m', strtotime($amortizationScheduleDate));
// 			$groupedDateMonths[$month][] = $amortizationScheduleDate;
// 		}

// 		$loan->amortizationSchedules()->delete();

// 		foreach ($groupedDateMonths as $groupedDateMonth) {
// 			foreach ($groupedDateMonth as $amortizationScheduleDate) {
// 				$runningBalance = number_format((float)$runningBalance - $principal, 2,  '.', '');

// 				$finalInterest = $interest / count($amortizationScheduleDates);
// 				$finalVat = $vat / count($amortizationScheduleDates);
// 				$finalDueAmount = $dueAmount / count($amortizationScheduleDates);

// 				$amortizations[] = [
// 					"dueDate" => $amortizationScheduleDate,
// 					"principalAmount" => number_format($principal, 3,  '.', ','),
// 					"interest" => number_format($finalInterest, 3),
// 					"vat" => number_format($finalVat, 3),
// 					"totalDue" => number_format($finalDueAmount, 3,  '.', ','),
// 					"runningBalance" =>  $runningBalance > 0 ? number_format($runningBalance, 3,  '.', ',') : 0,
// 				];

// 				$amortizationSchedule = new AmortizationSchedule();
// 				$amortizationSchedule->loan_id = $loan->id;
// 				$amortizationSchedule->year = date('Y', strtotime($amortizationScheduleDate));
// 				$amortizationSchedule->month = date('M', strtotime($amortizationScheduleDate));
// 				$amortizationSchedule->due_date = $amortizationScheduleDate;
// 				$amortizationSchedule->principal_amount = $principal;
// 				$amortizationSchedule->interest = $finalInterest;
// 				$amortizationSchedule->vat = $finalVat;
// 				$amortizationSchedule->total_payment = $finalDueAmount;
// 				$amortizationSchedule->running_balance = $runningBalance;
// 				$amortizationSchedule->save();
// 			}
// 		}

// 		$loanObject = [
// 			"principalAmount" => $principalAmount,
// 			"totalInterest" => $totalInterest,
// 			"totalVatAmount" => $totalVat,
// 			"totalAmount" => $totalAmount,
// 			"termsType" => $termsType,
// 			"terms" => $terms,
// 			"repaymentFrequency" => $repaymentFrequency,
// 			"numberOfRepayments" => $numberOfRepayments,
// 			"amortizations" => $amortizations
// 		];

// 		$loan->total_interest = $totalInterest;
// 		$loan->total_vat = $totalVat;
// 		$loan->total_amount = $totalAmount;
// 		$loan->terms_type = $termsType;
// 		$loan->terms = $terms;
// 		$loan->repayment_frequency = $repaymentFrequency;
// 		$loan->number_of_repayments = $numberOfRepayments;
// 		$loan->save();

// 		return $loanObject;
// 	}

// 	public function export()
// 	{
// 		return new BorrowerExport();
// 	}

// 	public function exportBorrowerLoans()
// 	{
// 		return new BorrowerLoanExport();
// 	}

// 	public function borrowerLoanFiles(Borrower $borrower)
// 	{
// 		return view('borrower.borrower-loanfiles', compact('borrower'));
// 	}

// 	public function borrowers(Request $request)
// 	{
// 		$customers = Customer::whereHas('borrower');

// 		$customers->select('id')->selectRaw('name as text');

// 		if ($request->search) {
// 			$customers->where('name', 'LIKE', '%' . $request->search . '%')
// 				->orWhere('company', 'LIKE', '%' . $request->search . '%');
// 		}

// 		$customers = $customers->paginate(5);

// 		return response()->json([
// 			'results' => $customers->items(),
// 			'hasMorePages' => $customers->hasMorePages()
// 		]);
// 	}

// 	public function customers(Request $request)
// 	{
// 		$customers = Customer::whereNotNull('name');

// 		$customers->select('id')->selectRaw('name as text');

// 		if ($request->search) {
// 			$customers->where('name', 'LIKE', '%' . $request->search . '%')
// 				->orWhere('company', 'LIKE', '%' . $request->search . '%');
// 		}

// 		$customers = $customers->paginate(5);

// 		return response()->json([
// 			'results' => $customers->items(),
// 			'hasMorePages' => $customers->hasMorePages()
// 		]);
// 	}

// 	public function borrowerBankTransactions(Borrower $borrower)
// 	{
// 		return view('borrower.borrower_bank_transaction.borrower_bank_transactions', compact('borrower'));
// 	}
// }
