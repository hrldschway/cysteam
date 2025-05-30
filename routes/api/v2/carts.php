<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\CartController;

Route::prefix('v2')->group(function () {
  Route::name('carts.')->group(function () {
    Route::post('carts/sync-cart', [CartController::class, 'syncCart'])->name('sync-cart');
  });

  Route::middleware('auth:api')->group(function () {
    Route::name('carts.')->group(function () {
      Route::get('carts', [CartController::class, 'index'])->name('index');
      Route::get('carts/{cart}', [CartController::class, 'show'])->name('show');

      Route::post('carts', [CartController::class, 'store'])->name('store');

      Route::put('carts/{cart}', [CartController::class, 'update'])->name('update');

      Route::delete('carts/{cart}', [CartController::class, 'destroy'])->name('destroy');
    });
  });
});
