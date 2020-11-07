<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthenticationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'prefix' => 'auth'
], function () {
    Route::post('login', [AuthenticationController::class, 'login'])->name('login');
    Route::post('register', [AuthenticationController::class, 'register'])->name('register');

    Route::group([
      'middleware' => 'auth:api'
    ], function() {
        Route::get('logout', [AuthenticationController::class, 'logout'])->name('logout');
        Route::get('user', [AuthenticationController::class, 'user'])->name('user');
    });
});

Route::prefix('api.')->middleware('auth:api')->group( function () {



});
