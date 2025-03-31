<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanFundController;

/**
     * Routes for loans
     * 
     * @return route
     */
    Route::name('loans.')->group(function () {
        Route::get('loans', [LoanController::class, 'index'])->name('index');
        Route::get('loans/create', [LoanController::class, 'create'])->name('create');
        Route::get('loans/make-repayment', [LoanController::class, 'makeRepayment'])->name('makeRepayment');
        Route::get('loans/loan-disbursements', [LoanController::class, 'loanDisbursements'])->name('loanDisbursements');
		Route::get('loans/{loan}/make-repayment', [LoanController::class, 'makeRepayment'])->name('loans.makeRepayment');
		Route::get('loans/loan-calculator', [LoanController::class, 'loanCalculator'])->name('loanCalculator');
        Route::get('loans/processing-loans', [LoanController::class, 'processingLoans'])->name('processingLoans');
        Route::get('loans/pending-charges', [LoanController::class, 'pendingCharges'])->name('pendingCharges');
		Route::get('loans/all-amortization-schedules', [LoanController::class, 'allAmortizationSchedules'])->name('allAmortizationSchedules');
        Route::get('borrowers/{borrower}/loans/loansExport', [LoanController::class, 'loansExport'])->name('loansExport');
        Route::get('loans/{loan}/amortization-schedule/amortizationScheduleExport', [LoanController::class, 'amortizationScheduleExport'])->name('amortizationScheduleExport');
        Route::get('loans/{loan}/amortization-schedule/print', [LoanController::class, 'printAmortizationSchedule'])->name('printAmortizationSchedule');
        Route::get('collection-transactions/{collectionTransaction}/loans/{loan}/cash-receipt/print', [LoanController::class, 'printCashReceipt'])->name('printCashReceipt');
        Route::get('loans/{loan}/loan-disclosure-and-acknowledgement/print', [LoanController::class, 'printDisclosureReceipt'])->name('printDisclosureReceipt');
        Route::get('loans/{loan}/non-negotiable-promisory-note/print', [LoanController::class, 'printNonNegotiablePromisoryNote'])->name('printNonNegotiablePromisoryNote');
        Route::get('borrowers/{borrower}/loans/{loan}/amortizations/create', [LoanController::class, 'createAmortization'])->name('createAmortization');
        Route::get('loans/{loan}/loan-disclosure-and-acknowledgement/update', [LoanController::class, 'createDisclosureReceipt'])->name('createDisclosureReceipt');
        Route::get('loans/{loan}/loan-files', [LoanController::class, 'loanFiles'])->name('loanFiles');
        Route::get('loans/edit/{loan}', [LoanController::class, 'edit'])->name('edit');
        Route::get('loans/{loan}', [LoanController::class, 'show'])->name('show');
        Route::get('loans/{loan}/collaterals/{collateral}', [LoanController::class, 'collateral'])->name('collateral');

        Route::post('loans/chart/borrower-payment-progress-chart/borrowers/{borrower}', [LoanController::class, 'borrowerPaymentProgressChart'])->name('borrowerPaymentProgressChart');
        Route::post('loans/chart/loan-payment-progress-chart/{loan}', [LoanController::class, 'loanPaymentProgressChart'])->name('loanPaymentProgressChart');
    });

    Route::name('loanFunds.')->group(function () {
        Route::get('loan-funds', [LoanFundController::class, 'index'])->name('index');
        Route::get('loan-funds/{loanFund}', [LoanFundController::class, 'show'])->name('show');
    });
