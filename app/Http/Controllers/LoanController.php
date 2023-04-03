<?php

namespace App\Http\Controllers;

use App\Enums\CollectionTransactionType;
use App\Models\Collateral;
use App\Enums\RepaymentFrequencyEnum;
use App\Exports\AmortizationExport;
use App\Exports\LoansExport;
use App\Helpers\AttributeAccessorHelper;
use App\Models\Borrower;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use PDF;

class LoanController extends Controller
{
    public function index()
    {
        return view('loans.index');
    }

    public function create()
    {
        return view('loans.create');
    }

    public function edit(Loan $loan)
    {
        return view('loans.edit', compact('loan'));
    }

    public function show(Loan $loan)
    {
        return view('loans.show', compact('loan'));
    }

    public function collateral(Loan $loan, Collateral $collateral)
    {
        return view('collateral.show', compact('loan', 'collateral'));
    }

    public function createAmortization(Borrower $borrower, Loan $loan)
    {
        if ($loan->confirmed_amortization) {
            session()->flash('status', "Amoritization schedule already generated");
            return Redirect::back();
        }

        $repaymentFrequencies = RepaymentFrequencyEnum::getValues();

        return view('loans.create_amortization', compact('repaymentFrequencies', 'loan'), [$borrower->id, $loan->id]);
    }

    public function loanCalculator(Borrower $borrower, Loan $loan)
    {
        $repaymentFrequencies = RepaymentFrequencyEnum::getValues();

        return view('loans.loan_calculator', compact('repaymentFrequencies'));
    }

    public function printDisclosureReceipt(Loan $loan)
    {
        $pdf = PDF::loadView('pdf.loan-disclosure-receipt', compact('loan'))->setPaper('letter');

        return $pdf->stream('disclosure-receipt.pdf');
    }

    public function printAmortizationSchedule(Loan $loan)
    {
        $pdf = PDF::loadView('pdf.amortization-schedule', compact('loan'))->setPaper('letter');

        return $pdf->stream('amortization-schedule.pdf');
    }

    public function printNonNegotiablePromisoryNote(Loan $loan)
    {
        $pdf = PDF::loadView('pdf.non-negotiable-promisory-note', compact('loan'))->setPaper('letter');

        return $pdf->stream('amortization-schedule.pdf');
    }

    public function printCashReceipt(CollectionTransaction $collectionTransaction, Loan $loan)
    {
        $pdf = PDF::loadView('pdf.cash-receipt', compact('collectionTransaction', 'loan'))->setPaper('letter');

        return $pdf->stream('amortization-schedule.pdf');
    }

    public function amortizationScheduleExport(Loan $loan)
    {
        return new AmortizationExport($loan);
    }

    public function createDisclosureReceipt(Loan $loan)
    {
        return view('loans.loan_disclosure', compact('loan'));
    }

    public function loanFiles(Loan $loan)
    {
        return view('loans.loan_files', compact('loan'));
    }

    public function loansExport(Request $request, Borrower $borrower, $selectedState = 'All')
    {
        return new LoansExport($request, $borrower, $selectedState);
    }

    public function borrowerPaymentProgressChart(Borrower $borrower)
    {
        $totalLoanAmount = (float) Loan::selectRaw('COALESCE(SUM(total_amount), 0) as total_amount')
            ->where('borrower_id', $borrower->id)
            ->pluck('total_amount')
            ->first();

        $totalAmountPaid = (float) CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_paid')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('collection_transactions.source_id', 'cancelled.source_id')
                    ->where('cancelled.type', CollectionTransactionType::CANCEL)
                    ->where('cancelled.source_type', Payment::class);
            })
            ->where('collection_transactions.borrower_id', $borrower->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereNull('cancelled.id')
            ->pluck('total_paid')
            ->first();

        return round((AttributeAccessorHelper::divnum($totalAmountPaid, $totalLoanAmount) * 100), 2);
    }

    public function loanPaymentProgressChart(Loan $loan)
    {
        $totalLoanAmount = (float) Loan::selectRaw('COALESCE(SUM(total_amount), 0) as total_amount')
            ->where('loan_id', $loan->id)
            ->pluck('total_amount')
            ->first();

        $totalAmountPaid = (float) CollectionTransaction::selectRaw('COALESCE(SUM(collection_transactions.amount), 0) as total_paid')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('collection_transactions.source_id', 'cancelled.source_id')
                    ->where('cancelled.type', CollectionTransactionType::CANCEL)
                    ->where('cancelled.source_type', Payment::class);
            })
            ->where('collection_transactions.loan_id', $loan->id)
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->whereNull('cancelled.id')
            ->pluck('total_paid')
            ->first();

        return AttributeAccessorHelper::divnum($totalAmountPaid, $totalLoanAmount);
    }
}
