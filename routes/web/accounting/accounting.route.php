<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountTitleController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CashFlowController;
use App\Http\Controllers\AccountingReportController;

Route::group(['middleware' => ['auth']], function () {
	/**
     * Routes for account title
     *
     * @return route
     */
    Route::name('accountTitles.')->group(function () {
        Route::get('account-titles', [AccountTitleController::class, 'index'])->middleware('can:viewAny,' . AccountTitle::class)->name('index');
        Route::get('account-titles/{accountTitle}', [AccountTitleController::class, 'show'])->middleware('can:view,accountTitle')->name('show');

        Route::delete('account-titles/{accountTitle}', [AccountTitleController::class, 'destroy'])->middleware('can:delete,accountTitle')->name('destroy');
    });

	
	Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');

	Route::name('budgets.')->group(function () {
		Route::get('/accounting/budgets', [BudgetController::class, 'index'])->name('budgets.index');
		Route::get('/accounting/budgets/create', [BudgetController::class, 'create'])->name('create');
    });

	Route::name('cashFlows.')->group(function () {
		Route::get('cash-flows', [CashFlowController::class, 'index'])->name('index');
		Route::get('cash-flows/cashflow-templates', [CashFlowController::class, 'cashflowTemplates'])->name('cashflowTemplates');
    });

	Route::name('accounting.')->group(function () {
		Route::get('accounting/reports/profit-and-loss/monthly-reports', [AccountingReportController::class, 'monthlyReports'])->name('monthlyReports');
		Route::get('accounting/reports/profit-and-loss/{monthName}/daily-reports', [AccountingReportController::class, 'dailyReports'])->name('dailyReports');
    });

});