<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\CategoryController;

Route::prefix('v2')->group(function () {
  Route::middleware('auth:api')->group(function () {
    Route::name('categories.')->group(function () {
      Route::get('categories', [CategoryController::class, 'index'])->name('index');
    });
  });
});
