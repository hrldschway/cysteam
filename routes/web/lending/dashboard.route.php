<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LendingDashboardController;
/**
     * Route for lending dashboard
     * 
     * @return route
     */
    Route::name('lendingDashboards.')->group(function () {
        Route::get('lending-dashboard', [LendingDashboardController::class, 'lendingDashboard'])->name('lendingDashboard');
        Route::get('portfolio', [LendingDashboardController::class, 'portfolio'])->name('portfolio');
        Route::get('accounts-overview', [LendingDashboardController::class, 'accountsOverview'])->name('accountsOverview');
        Route::get('portfolio/loan-collection-details', [LendingDashboardController::class, 'loanCollectionDetails'])->name('loanCollectionDetails');
        Route::get('accounts-overview/loan-status', [LendingDashboardController::class, 'loanStatus'])->name('loanStatus');
        Route::get('portfolio/loan-receivable-details', [LendingDashboardController::class, 'loanReceivables'])->name('loanReceivables');
        Route::get('portfolio/processing-fees', [LendingDashboardController::class, 'processingFees'])->name('processingFees');
        Route::get('portfolio/receivable-penalties', [LendingDashboardController::class, 'receivablePenalties'])->name('receivablePenalties');
        Route::get('portfolio/loan-releases', [LendingDashboardController::class, 'loanReleases'])->name('loanReleases');
        Route::get('lending/database-uploader', [LendingDashboardController::class, 'uploadDatabase'])->name('uploadDatabase');
    });
