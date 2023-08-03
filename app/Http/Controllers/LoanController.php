<?php

namespace App\Http\Controllers;

use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\Collateral;
use App\Enums\RepaymentFrequencyEnum;
use App\Exports\AmortizationExport;
use App\Exports\LoansExport;
use App\Helpers\AttributeAccessorHelper;
use App\Models\AmortizationSchedule;
use App\Models\Borrower;
use App\Models\ReceiptLoanBalance;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use PDF;
use App\Enums\CollectionTransactionType;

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

		$receiptLoanBalance = ReceiptLoanBalance::where('transaction_code', $collectionTransaction->transaction_code)->where('loan_id', $loan->id)->get();
		
		$receiptLoanBalance = $receiptLoanBalance ? $receiptLoanBalance[0] : null;

        
        $amortizationSchedule = AmortizationSchedule::find($collectionTransaction->amortization_schedule_id);

        $totalAmortizationPayment = (float) $receiptLoanBalance->principal_amount + $receiptLoanBalance->interest_amount + $receiptLoanBalance->vat_amount;

        $pdf = PDF::loadView('pdf.cash-receipt', compact(
            'loan',
            'amortizationSchedule',
			'totalAmortizationPayment',
			'receiptLoanBalance'
        ))
            ->setPaper('letter');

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
        $borrowerPrincipalAmount = (float) Loan::selectRaw(
            'SUM(amount) AS principal_amount'
        )
            ->where('borrower_id', $borrower->id)
            ->whereIn('state', [LoanState::APPROVED, LoanState::FULLY_PAID, LoanState::OPEN])
            ->pluck('principal_amount')
            ->first();

        $paidPrincipalAmount = (float) CollectionTransaction::selectRaw(
            'SUM(collection_transactions.amount) as paid_principal'
        )
            ->whereIn(
                'collection_transactions.loan_id',
                Loan::select('id')
                    ->where(
                        'borrower_id',
                        $borrower->id
                    )->pluck('id')
            )
            ->where('collection_transactions.remarks', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
            ->pluck('paid_principal')
            ->first();

        return round(min((AttributeAccessorHelper::divnum($paidPrincipalAmount, $borrowerPrincipalAmount) * 100), 100), 2);
    }

    public function loanPaymentProgressChart(Loan $loan)
    {
        $loanPaidPrincipal = (float) CollectionTransaction::selectRaw(
            'SUM(collection_transactions.amount) AS paid_principal'
        )
            ->where('collection_transactions.loan_id', $loan->id)
            ->where('collection_transactions.remarks', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
            ->pluck('paid_principal')
            ->first();

        return round(min(AttributeAccessorHelper::divnum($loanPaidPrincipal, $loan->amount) * 100, 100), 2);
    }
}
