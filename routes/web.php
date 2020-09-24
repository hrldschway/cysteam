<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MunicipalityController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Municipality Routes
Route::get('municipalities/create', [MunicipalityController::class, 'create'])->middleware('auth')->name('municipalities.create');
Route::get('municipalities', [MunicipalityController::class, 'index'])->middleware('auth')->name('municipalities.index');
Route::get('municipalities/edit/{municipality}', [MunicipalityController::class, 'edit'])->middleware('auth')->name('municipalities.edit');
Route::get('municipalities/{municipality}', [MunicipalityController::class, 'show'])->middleware('auth')->name('municipalities.show');

Route::post('municipalities', [MunicipalityController::class, 'store'])->middleware('auth')->name('municipalities.store');
Route::put('municipalities/{municipality}', [MunicipalityController::class, 'update'])->middleware('auth')->name('municipalities.update');
Route::delete('municipalities/{municipality}', [MunicipalityController::class, 'destroy'])->middleware('auth')->name('municipalities.destroy');
