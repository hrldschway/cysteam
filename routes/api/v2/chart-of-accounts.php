<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\ChartOfAccountController;

Route::prefix('v2')->group(function () {
  Route::middleware('auth:api')->group(function () {
    Route::name('chart-of-accounts.')->group(function () {
      Route::get('chart-of-accounts', [ChartOfAccountController::class, 'index'])->name('index');
    });
  });
});
