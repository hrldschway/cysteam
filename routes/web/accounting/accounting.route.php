<?php
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth']], function () {
	/**
     * Routes for account title
     *
     * @return route
     */
    Route::name('accountTitles.')->group(function () {
        Route::get('account-titles', [AccountTitleController::class, 'index'])->middleware('can:viewAny,' . AccountTitle::class)->name('index');
        Route::get('account-titles/{accountTitle}', [AccountTitleController::class, 'show'])->middleware('can:view,accountTitle')->name('show');

        Route::delete('account-titles/{accountTitle}', [AccountTitleController::class, 'destroy'])->middleware('can:delete,accountTitle')->name('destroy');
    });

});