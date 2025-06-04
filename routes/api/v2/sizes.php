<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\SizeController;

Route::prefix('v2')->group(function () {
  Route::middleware('auth:api')->group(function () {
    Route::name('sizes.')->group(function () {
      Route::get('sizes', [SizeController::class, 'index'])->name('index');
    });
  });
});
