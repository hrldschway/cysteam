<?php

namespace App\Http\Controllers;

use App\Enums\BorrowerApplicationState;
use App\Enums\ChargeType;
use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Enums\UserRole;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\ExpenseDistribution;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Models\LoanPenalty;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\CollectionTransaction;
use App\Models\LoanFund;
use App\Models\SavingsAccounts;

class LendingDashboardController extends Controller
{
    public function lendingDashboard(Request $request)
    {
        $totalBorrowers = Borrower::count();

        $activeBorrowers = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::OPEN);
        })->count();

        $fullyPaidBorrowers = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::FULLY_PAID);
        })->count();

        $newBorrowersThisMonth = Borrower::wherehas('loans', function ($query) {
            $query->whereDate('created_at', '>=', Carbon::today()->subDays(30));
        })->count();

        $newBorrowersLastThreeMonths = Borrower::wherehas('loans', function ($query) {
            $query->where('created_at', '>=', Carbon::now()->subMonths(3));
        })->count();

        $newBorrowersThisYear = Borrower::wherehas('loans', function ($query) {
            $query->whereYear('created_at', '>=', Carbon::now()->year);
        })->count();

        $processingLoans = BorrowerApplication::where('state', BorrowerApplicationState::IN_PROGRESS)->count();

        $deniedLoansThisMonth = BorrowerApplication::where('state', BorrowerApplicationState::REJECTED)->whereMonth('updated_at', Carbon::now()->month)->count();

        $deniedLoansThisYear = BorrowerApplication::where('state', BorrowerApplicationState::REJECTED)->whereYear('updated_at', Carbon::now()->year)->count();

        $fullyPaidLoansThisMonth = Loan::where('state', LoanState::FULLY_PAID)->whereMonth('updated_at', Carbon::now()->month)->count();

        $fullyPaidLoansThisYear = Loan::where('state', LoanState::FULLY_PAID)->whereYear('updated_at', Carbon::now()->year)->count();

        $defaultLoansThisMonth = Loan::where('state', LoanState::DEFAULT)->whereMonth('updated_at', Carbon::now()->month)->count();

        $defaultLoansThisYear = Loan::where('state', LoanState::DEFAULT)->whereYear('updated_at', Carbon::now()->year)->count();

        $openLoans = Loan::where('state', LoanState::OPEN)->count();

        $openLoansReleasedThisMonth = Loan::where('state', LoanState::OPEN)->whereMonth('updated_at', Carbon::now()->month)->count();

        $notTakeUpLoansThisMonth = Loan::where('state', LoanState::NOT_TAKEN_UP)->whereMonth('updated_at', Carbon::now()->month)->count();

        $notTakeUpLoansThisYear = Loan::where('state', LoanState::NOT_TAKEN_UP)->whereYear('updated_at', Carbon::now()->year)->count();

        $netProceedsThisMonth = Loan::whereMonth('updated_at', Carbon::now()->month)->sum('net_proceeds');

        $netProceedsThisYear = Loan::whereYear('updated_at', Carbon::now()->year)->sum('net_proceeds');

        $totalLoans = Loan::sum('amount');

        $totalLoansThisMonth = Loan::whereMonth('updated_at', Carbon::now()->month)->sum('amount');

        $totalLoansThisYear = Loan::whereYear('updated_at', Carbon::now()->year)->sum('amount');

        $totalInterest = Loan::sum('total_interest');

        $totalInterestThisMonth = Loan::whereMonth('updated_at', Carbon::now()->month)->sum('total_interest');

        $totalInterestThisYear = Loan::whereYear('updated_at', Carbon::now()->year)->sum('total_interest');

        $loanProcessingFees = LoanDeduction::where('loan_deduction_type', LoanDeductionType::LOAN_PROCESSING);

        $totalLoanProcessingFeeThisMonth = $loanProcessingFees->whereMonth('updated_at', Carbon::now()->month)->sum('amount');

        $totalLoanProcessingFeeThisYear = $loanProcessingFees->whereYear('updated_at', Carbon::now()->year)->sum('amount');

        $principalOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('amount');

        $interestOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('total_interest');

        $totalOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('total_amount');

        $totalPenaltyOutstandingOpenLoans = LoanPenalty::whereHas('loan', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->where('charge_type', ChargeType::PENALTY)->sum('amount');

        $penaltyThisMonth = LoanPenalty::whereMonth('created_at', Carbon::now()->month)->where('is_submitted', 1)->sum('amount');

        $penaltyThisYear = LoanPenalty::whereYear('created_at', Carbon::now()->year)->where('is_submitted', 1)->sum('amount');

        $feeOutsdandingOpenLoans = LoanDeduction::wherehas('loan', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->sum('amount');

        return view('lending_dashboard.index', compact(
            'totalBorrowers',
            'processingLoans',
            'deniedLoansThisMonth',
            'deniedLoansThisYear',
            'fullyPaidLoansThisYear',
            'fullyPaidLoansThisMonth',
            'defaultLoansThisMonth',
            'defaultLoansThisYear',
            'activeBorrowers',
            'fullyPaidBorrowers',
            'netProceedsThisMonth',
            'netProceedsThisYear',
            'openLoans',
            'openLoansReleasedThisMonth',
            'newBorrowersThisMonth',
            'newBorrowersLastThreeMonths',
            'newBorrowersThisYear',
            'notTakeUpLoansThisMonth',
            'notTakeUpLoansThisYear',
            'totalLoans',
            'totalLoansThisMonth',
            'totalLoansThisYear',
            'totalInterest',
            'totalInterestThisMonth',
            'totalInterestThisYear',
            'totalLoanProcessingFeeThisMonth',
            'totalLoanProcessingFeeThisYear',
            'principalOutstandingOpenLoans',
            'interestOutstandingOpenLoans',
            'totalOutstandingOpenLoans',
            'penaltyThisMonth',
            'penaltyThisYear',
            'feeOutsdandingOpenLoans',
            'totalPenaltyOutstandingOpenLoans'
        ));
    }

    public function portfolio(Request $request)
    {
        $filter = $request->filter;
        $start = $request->start;
        $end = $request->end;

		if (!$request->start && !$request->filter=='range') {
			$now = Carbon::now();
			// Todo: get url from route
			return redirect("portfolio?filter=range&start=".$now->startOfMonth()->format('Y-m-d')."&end=".$now->endOfMonth()->format('Y-m-d'));
		}

        $totalLoanReleases = BorrowerApplication::when($start && $end, function ($query) use ($start, $end) {
                $query->whereBetween('released_date', [$start, $end]);
            })->where('state', '=', BorrowerApplicationState::APPROVED)->sum('approved_amount');

        $totalOutstandingOpenLoans = AmortizationSchedule::filterByDate($filter)->sum('total_payment');

        $interestOutstandingOpenLoans = AmortizationSchedule::filterByDate($filter)->sum('interest');

        $principalOutstandingOpenLoans = AmortizationSchedule::filterByDate($filter)->sum('principal_amount');

        $totalVatOpenLoans = AmortizationSchedule::filterByDate($filter)->sum('vat');

        $totalPenalty = LoanPenalty::where('charge_type', ChargeType::PENALTY)->where('is_submitted', 1)->filterByDate($filter)->sum('amount');

        $totalCharges = LoanPenalty::where('charge_type', ChargeType::CHARGES)->where('is_submitted', 1)->filterByDate($filter)->sum('amount');

        $totalReceivables = $totalOutstandingOpenLoans + $totalPenalty;

		$totalPrincipalAmount = CollectionTransaction::whereDate('due_date_at', '>=', request()->start)
			->whereDate('due_date_at', '<=', request()->end)
			->where('type', 'payment')
			->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
			->where('deleted_at', null)
			->sum('amount');

        $totalInterestAmount = CollectionTransaction::whereDate('due_date_at', '>=', request()
			->start)->whereDate('due_date_at', '<=', request()->end)
			->where('type', 'payment')
			->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
			->where('deleted_at', null)
			->sum('amount');

		$totalVatAmount = CollectionTransaction::whereDate('due_date_at', '>=', request()
			->start)->whereDate('due_date_at', '<=', request()->end)
			->where('type', 'payment')
			->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)
			->where('deleted_at', null)
			->sum('amount');

		// Todo: decide if we get this from collection transaction
        $totalProcessingFee = LoanDeduction::where('loan_deduction_type', LoanDeductionType::LOAN_PROCESSING)->filterByDate($filter)->sum('amount');

		$totalPenaltyCollected = CollectionTransaction::whereDate('due_date_at', '>=', request()
			->start)->whereDate('due_date_at', '<=', request()->end)
			->where('type', 'payment')
			->where('payment_type', PaymentAmountType::PENALTY)
			->where('deleted_at', null)
			->sum('amount');

        $totalCollected = $totalPrincipalAmount + $totalInterestAmount + $totalVatAmount + $totalProcessingFee + $totalPenaltyCollected;

        $expenseDistributions = ExpenseDistribution::select('account_title_id')
            ->selectRaw('SUM(amount) as amount')
            ->filterByDate($filter)
            ->groupBy('account_title_id')->get();

        $totalProcessingLoans = Loan::where('state', LoanState::PROCESSING)->count();
        $totalSavingsAccountCurrentBalance = SavingsAccounts::whereHas('customer')->sum('current_balance');
        $totalLoanFunds = LoanFund::sum('available_amount');
        $columnWidth = $this->getColumnWidthOfStatistics();

        return view('lending_dashboard.portfolio', compact(
            'totalLoanReleases',
            'principalOutstandingOpenLoans',
            'interestOutstandingOpenLoans',
            'totalOutstandingOpenLoans',
            'totalPenalty',
            'totalCharges',
            'totalPrincipalAmount',
            'totalInterestAmount',
            'totalVatAmount',
            'totalProcessingFee',
            'totalPenaltyCollected',
            'totalCollected',
            'totalVatOpenLoans',
            'totalReceivables',
            'expenseDistributions',
            'totalProcessingLoans',
            'totalSavingsAccountCurrentBalance',
            'totalLoanFunds',
            'columnWidth'
        ));
    }

    public function getColumnWidthOfStatistics()
    {
        $columnWidth = 'col-md-4';

        if (env('SAVINGS_ACCOUNTS') && env('LOAN_FUND')) {
            $columnWidth = 'col-md-4';
        } elseif (!env('SAVINGS_ACCOUNTS') && env('LOAN_FUND')) {
            $columnWidth = 'col-md-6';
        } elseif (env('SAVINGS_ACCOUNTS') && !env('LOAN_FUND')) {
            $columnWidth = 'col-md-6';
        } elseif (!env('SAVINGS_ACCOUNTS') && !env('LOAN_FUND')) {
            $columnWidth = 'col-md-12';
        }

        return $columnWidth;
    }

    public function accountsOverview(Request $request, $selectedFilter = 'All')
    {
        $filter = $request->filter;

        $totalAccount = Borrower::filterByDate($filter)->count();

        $totalActiveAccount = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::OPEN);
        })->filterByDate($filter)->count();

        $totalClosedAccount = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::FULLY_PAID);
        })->filterByDate($filter)->count();

        $newBorrowers = Borrower::wherehas('loans', function ($query) use ($request) {
            $query->filterByDate($request->filter);
        })->count();

        $processingLoans = Loan::where('state', LoanState::PROCESSING)->filterByDate($filter)->count();

        $deniedLoans = BorrowerApplication::where('state', BorrowerApplicationState::REJECTED)->filterByDate($filter)->count();

        $fullyPaidLoans = Loan::where('state', LoanState::FULLY_PAID)->filterByDate($filter)->count();

        $defaultLoans = Loan::where('state', LoanState::DEFAULT)->filterByDate($filter)->count();

        $openLoans = Loan::where('state', LoanState::OPEN)->filterByDate($filter)->count();

        $notTakeUpLoansTotal = Loan::where('state', LoanState::NOT_TAKEN_UP)->filterByDate($filter)->count();

        $principalOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('amount');

        $interestOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('total_interest');

        $totalOutstandingOpenLoans = Loan::where('state', LoanState::OPEN)->sum('total_amount');

        $totalPenaltyOutstandingOpenLoans = LoanPenalty::whereHas('loan', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->where('charge_type', ChargeType::PENALTY)->sum('amount');

        $feeOutsdandingOpenLoans = LoanDeduction::wherehas('loan', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->sum('amount');

        $badBorrowers = Borrower::whereHas('loans', function ($query) {
            $query->where('state', LoanState::OPEN);
        })->whereHas('collectionTransactions', function ($query) {
            $query->whereHas('payments', function ($query) {
                $query->where('created_at', '<=', Carbon::now()->subMonths(3));
            });
        })->count();

        return view('lending_dashboard.accounts_overview', compact(
            'totalAccount',
            'totalActiveAccount',
            'totalClosedAccount',
            'newBorrowers',
            'deniedLoans',
            'fullyPaidLoans',
            'defaultLoans',
            'openLoans',
            'notTakeUpLoansTotal',
            'principalOutstandingOpenLoans',
            'interestOutstandingOpenLoans',
            'totalOutstandingOpenLoans',
            'totalPenaltyOutstandingOpenLoans',
            'feeOutsdandingOpenLoans',
            'selectedFilter',
            'processingLoans',
            'badBorrowers'
        ));
    }

    public function loanCollectionDetails()
    {
        return view('lending_dashboard.details.loan_collection_details');
    }

    public function loanStatus()
    {
        return view('lending_dashboard.details.loan_status');
    }

    public function loanReceivables()
    {
        return view('lending_dashboard.details.loan_receivables');
    }

    public function processingFees()
    {
        return view('lending_dashboard.details.processing_fees');
    }

    public function receivablePenalties()
    {
        return view('lending_dashboard.details.penalties');
    }

    public function loanReleases()
    {
        return view('lending_dashboard.details.loan_releases');
    }

    public function uploadDatabase()
    {
        abort_unless(auth()->user() && auth()->user->hasAnyRole(['Super Admin']), 401, 'You are not allowed to access this page.');
        return view('lending.database-uploader');
    }
}
