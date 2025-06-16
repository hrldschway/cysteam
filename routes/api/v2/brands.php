<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\ItemController;

Route::prefix('v2')->group(function () {
  Route::middleware('auth:api')->group(function () {
    Route::name('brands.')->group(function () {
      Route::get('brands', [ItemController::class, 'index'])->name('index');
    });
  });
});
