<?php

namespace App\Http\Controllers;

use App\Enums\BorrowerApplicationState;
use App\Enums\ChargeType;
use App\Enums\LoanDeductionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\BorrowerApplication;
use App\Models\Loan;
use App\Models\LoanDeduction;
use App\Models\LoanPenalty;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

        $newBorrowersThisMonth = Borrower::wherehas('loans', function ($query){
            $query->whereDate('created_at', '>=', Carbon::today()->subDays(30));
        })->count();

        $newBorrowersLastThreeMonths = Borrower::wherehas('loans', function ($query){
            $query->where('created_at', '>=', Carbon::now()->subMonths(3));
        })->count();

        $newBorrowersThisYear = Borrower::wherehas('loans', function ($query){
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

        $totalPenaltyOutstandingOpenLoans = LoanPenalty::whereHas('loan', function ($query){
            $query->where('state', LoanState::OPEN);
        })->where('charge_type', ChargeType::PENALTY)->sum('amount');

        $penaltyThisMonth = LoanPenalty::whereMonth('created_at', Carbon::now()->month)->where('is_submitted', 1)->sum('amount');

        $penaltyThisYear = LoanPenalty::whereYear('created_at', Carbon::now()->year)->where('is_submitted', 1)->sum('amount');

        $feeOutsdandingOpenLoans = LoanDeduction::wherehas('loan', function ($query){
            $query->where('state', LoanState::OPEN);
        })->sum('amount');

        return view('lending_dashboard.index', compact('totalBorrowers', 'processingLoans', 'deniedLoansThisMonth',  'deniedLoansThisYear', 'fullyPaidLoansThisYear', 
            'fullyPaidLoansThisMonth', 'defaultLoansThisMonth', 'defaultLoansThisYear', 'activeBorrowers', 'fullyPaidBorrowers',
            'netProceedsThisMonth', 'netProceedsThisYear', 'openLoans', 'openLoansReleasedThisMonth', 'newBorrowersThisMonth',
            'newBorrowersLastThreeMonths', 'newBorrowersThisYear', 'notTakeUpLoansThisMonth', 'notTakeUpLoansThisYear', 'totalLoans',
            'totalLoansThisMonth', 'totalLoansThisYear', 'totalInterest', 'totalInterestThisMonth', 'totalInterestThisYear',
            'totalLoanProcessingFeeThisMonth', 'totalLoanProcessingFeeThisYear', 'principalOutstandingOpenLoans', 'interestOutstandingOpenLoans',
            'totalOutstandingOpenLoans', 'penaltyThisMonth', 'penaltyThisYear', 'feeOutsdandingOpenLoans', 'totalPenaltyOutstandingOpenLoans'));
    }

    public function portfolio(Request $request)
    {
        $filter = $request->filter;

        $totalLoanReleases = Loan::filterByDate($filter)->sum('amount');
        
        $totalOutstandingOpenLoans = Loan::filterByDate($filter)->where('state', LoanState::OPEN)->sum('total_amount');

        $interestOutstandingOpenLoans = Loan::filterByDate($filter)->where('state', LoanState::OPEN)->sum('total_interest');

        $principalOutstandingOpenLoans = Loan::filterByDate($filter)->where('state', LoanState::OPEN)->sum('amount');

        $totalVatOpenLoans = Loan::filterByDate($filter)->where('state', LoanState::OPEN)->sum('total_vat');

        $totalPenalty = LoanPenalty::where('charge_type', ChargeType::PENALTY)->where('is_submitted', 1)->filterByDate($filter)->sum('amount');

        $totalCharges = LoanPenalty::where('charge_type', ChargeType::CHARGES)->where('is_submitted', 1)->filterByDate($filter)->sum('amount');

        $totalReceivables = $totalOutstandingOpenLoans + $totalPenalty;

        $totalPrincipalAmount = Payment::where('payment_amount_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->filterByDate($filter)->sum('amount');

        $totalInterestAmount = Payment::where('payment_amount_type', PaymentAmountType::LENDING_LOAN_INTEREST)->filterByDate($filter)->sum('amount');

        $totalVatAmount = Payment::where('payment_amount_type', PaymentAmountType::LENDING_LOAN_VAT)->filterByDate($filter)->sum('amount');

        $totalProcessingFee = LoanDeduction::where('loan_deduction_type', LoanDeductionType::LOAN_PROCESSING)->filterByDate($filter)->sum('amount');

        $totalPenaltyCollected = Payment::whereHas('collectionTransaction', function ($query){
            $query->where('source_type', 'App\Models\LoanPenalty');
        })->filterByDate($filter)->sum('amount');

        $totalCollected = $totalPrincipalAmount + $totalInterestAmount + $totalVatAmount + $totalProcessingFee + $totalPenaltyCollected;

        return view('lending_dashboard.portfolio', compact('totalLoanReleases', 'principalOutstandingOpenLoans', 'interestOutstandingOpenLoans', 
            'totalOutstandingOpenLoans', 'totalPenalty', 'totalCharges', 'totalPrincipalAmount', 'totalInterestAmount', 'totalVatAmount', 'totalProcessingFee', 
            'totalPenaltyCollected', 'totalCollected', 'totalVatOpenLoans', 'totalReceivables'));
    }

    public function accountsOverview(Request $request)
    {
        $filter = $request->filter;

        $totalAccount = Borrower::filterByDate($filter)->count();

        $totalActiveAccount = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::OPEN);
        })->filterByDate($filter)->count();

        $totalClosedAccount = Borrower::whereHas('loans', function ($query) use ($request) {
            $query->where('state', LoanState::FULLY_PAID);
        })->filterByDate($filter)->count();

        $newBorrowersThisMonth = Borrower::wherehas('loans', function ($query){
            $query->whereDate('created_at', '>=', Carbon::today()->subDays(30));
        })->count();

        $newBorrowersThisYear = Borrower::wherehas('loans', function ($query){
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

        return view('lending_dashboard.accounts_overview', compact('totalAccount', 'totalActiveAccount', 'totalClosedAccount', 'newBorrowersThisMonth', 
            'newBorrowersThisYear', 'deniedLoansThisMonth', 'deniedLoansThisYear', 'fullyPaidLoansThisMonth', 'fullyPaidLoansThisYear',
            'defaultLoansThisMonth', 'defaultLoansThisYear', 'openLoans', 'openLoansReleasedThisMonth', 'notTakeUpLoansThisMonth',
            'notTakeUpLoansThisYear'));
    }

    public function loanCollectionDetails()
    {
        return view('lending_dashboard.details.loan_collection_details');
    }
}
