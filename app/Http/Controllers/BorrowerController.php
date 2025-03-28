<?php

namespace App\Http\Controllers;

use App\Enums\WorkingStatus;
use App\Http\Requests\BorrowerRequest;
use App\Models\Borrower;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\AmortizationSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanDeductionType;
use App\Traits\CollectionTrait;
use App\Exports\BorrowerApplicationExport;
use App\Exports\BorrowerExport;
use App\Exports\Borrowers\BorrowerLoanExport;
use App\Models\BankTransaction;
use App\Models\BorrowerApplication;
use App\Models\CollectionTransaction;
use App\Models\Comment;
use App\Models\LoanDeduction;
use App\Models\LoanPenalty;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Lending\AmortizationScheduleService;
use App\Services\Lending\LoanFundService;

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

		$borrowerComments = Comment::where('commentable_type', Borrower::class)
			->where('commentable_id', $borrower->id)->count();

		return view('borrower.show', 
			compact(
				'borrower', 'totalLoanPenaltiesAmount', 
				'borrowerBankTransactionsCount', 'borrowerComments'
			));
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

	public function loanApplicationDetails(Loan $loan, BorrowerApplication $borrowerApplication)
	{
		return view('borrower.borrower_application.borrower_application_details', 
			compact(
				'loan',
				'borrowerApplication'
			)
		);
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
		$principalAmount = (float)$request->principalAmount;
		$interestRate = (float)$request->interest;
		$firstDueDate = $request->firstDueDate;
		$interestMethod = $request->interestMethod;
		$vatPercentage = (float)$request->vatPercentage;
		$term = $request->terms;
		$repaymentFrequency = $request->repaymentFrequency; //RepaymentFrequencyEnum::WEEKLY; // ENUM: Daily | Weekly | Bimonthly | Monthly

		$amortizations = $amortizationScheduleService->generateAmortizationSchedule($principalAmount, $interestMethod, $interestRate, $firstDueDate, $term, $repaymentFrequency, $vatPercentage);
		

		$loan->amortizationSchedules()->delete();
		$loan->collectionTransactions()->delete();

		$totalInterest = 0;
		$totalVat = 0;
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
		$loan->total_amount =(float) $amortizations['totalPayments'];
		$loan->terms_type = $request->termsType;
		$loan->terms = $term;
		$loan->interest_rate = $interestRate;
		$loan->interest_method = $interestMethod;
		$loan->repayment_frequency = $repaymentFrequency;
		$loan->vat_percentage = $vatPercentage;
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

			try {
				// Get LoanFundService from the service container
				$loanFundService = app(LoanFundService::class);
				
				// Record the repayment in loan fund transactions
				$loanFundService->disburseLoan($loan, "Disbursement of Loan {$loan->loan_number}");
			} catch (\Exception $e) {
				// Log the error=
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

	public function borrowerComments(Borrower $borrower)
	{
		return view('borrower.borrower-comments', compact('borrower'));
	}
}
