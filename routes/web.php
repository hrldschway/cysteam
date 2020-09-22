<?php

use App\Http\Controllers\MedicineController;
use App\Models\Medicine;
use Illuminate\Support\Facades\Route;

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

// Medicines Route
Route::get('medicines/create', [MedicineController::class, 'create'])->middleware('auth')->name('medicines.create');
Route::get('medicines', [MedicineController::class, 'index'])->middleware('auth')->name('medicines.index');
Route::get('medicines/edit/{medicine}', [MedicineController::class, 'edit'])->middleware('auth')->name('medicines.edit');
Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->middleware('auth')->name('medicines.show');

Route::post('medicines', [MedicineController::class, 'store'])->middleware('auth')->name('medicines.store');
Route::put('medicines/{medicine}', [MedicineController::class, 'update'])->middleware('auth')->name('medicines.update');
Route::delete('medicines/{medicine}', [MedicineController::class, 'destroy'])->middleware('auth')->name('medicines.destroy');