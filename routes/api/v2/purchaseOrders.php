<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\PurchaseOrderController;

Route::middleware('auth:api')->prefix('v2')->group(function () {

  Route::name('purchase-orders.')->group(function () {
    Route::get('purchase-orders', [PurchaseOrderController::class, 'index']);
    Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show']);

    Route::post('purchase-orders', [PurchaseOrderController::class, 'store']);

    Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update']);

    Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy']);
  });
});
