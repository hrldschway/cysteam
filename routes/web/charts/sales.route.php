<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Charts\SaleChartController;

Route::group(['middleware' => ['auth']], function () {
    Route::get('charts/sales/sales-by-day-of-week', [SaleChartController::class, 'getSalesByDayOfWeek'])->name('getSalesByDayOfWeek');
	Route::get('charts/sales/last-three-months-sales', [SaleChartController::class, 'getLastThreeMonthsSalesByMonth'])->name('getLastThreeMonthsSalesByMonth');
});
