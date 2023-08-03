<?php

use App\Http\Controllers\PayableVoucherController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth']], function () {
    /**
     * Routes or payable_vouchers.
     *
     * @return route
     */
    Route::name('payableVouchers.')->group(function () {
        Route::get('payable-vouchers', [PayableVoucherController::class, 'index'])->name('index');
        Route::get('payable-vouchers/create', [PayableVoucherController::class, 'create'])->name('create');
        Route::get('payable-vouchers/{payableVoucher}/edit', [PayableVoucherController::class, 'edit'])->name('edit');
        Route::get('payable-vouchers/{payableVoucher}/show', [PayableVoucherController::class, 'show'])->name('show');
        Route::get('payable-vouchers/{payableVoucher}/print', [PayableVoucherController::class, 'printPayableVoucher'])->name('printPayableVoucher');
    });
});
