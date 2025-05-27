<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\ItemController;

Route::prefix('v2')->group(function () {
  Route::middleware('auth:api')->group(function () {
    Route::name('items.')->group(function () {
      Route::get('items', [ItemController::class, 'index'])->name('index');
    });
  });
});
