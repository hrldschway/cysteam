<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;

Route::group(['middleware' => ['auth']], function () {
    Route::get('sales/sales-summary', [SaleController::class, 'salesSummary'])->name('salesSummary');
});
