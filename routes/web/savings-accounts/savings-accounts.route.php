<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SavingsAccountTypeController;
use App\Http\Controllers\SavingsAccountsController;

Route::group(['middleware' => ['auth']], function () {

	// Savings Accounts Routes
	Route::resource('savings-accounts', SavingsAccountsController::class);

	// Add this route for SavingsTransactionController
	Route::get('/savings-transactions', [App\Http\Controllers\SavingsTransactionController::class, 'index'])->name('savings-transactions.index');

	// Savings Account Routes
	Route::name('savings-accounts.')->prefix('savings-accounts')->group(function () {
	    Route::get('/', [SavingsAccountsController::class, 'index'])->name('index');
	    Route::get('/dashboard', [SavingsAccountsController::class, 'dashboard'])->name('dashboard');
	    Route::get('/{savingsAccount}', [SavingsAccountsController::class, 'show'])->name('show');
	    Route::get('/{savingsAccount}/statement', [SavingsAccountsController::class, 'statement'])->name('statement');
	});
	
	Route::name('savingsAccountTypes.')->prefix('savings-account-types')->group(function () {
		Route::get('/', [SavingsAccountTypeController::class, 'index'])->name('index');
	});
});