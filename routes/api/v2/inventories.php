<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\InventoryController;

Route::middleware('auth:api')->prefix('v2')->group(function () {

  Route::name('inventories.')->group(function () {
    Route::get('inventories', [InventoryController::class, 'index']);
    Route::get('inventories/{inventory}', [InventoryController::class, 'show']);

    Route::post('inventories', [InventoryController::class, 'store']);

    Route::put('inventories/{inventory}', [InventoryController::class, 'update']);

    Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy']);
  });
});
