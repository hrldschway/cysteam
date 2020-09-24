<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ShelveController;
use App\Models\Medicine;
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
// Medicines Routes
Route::get('medicines/create', [MedicineController::class, 'create'])->middleware('auth')->name('medicines.create');
Route::get('medicines', [MedicineController::class, 'index'])->middleware('auth')->name('medicines.index');
Route::get('medicines/edit/{medicine}', [MedicineController::class, 'edit'])->middleware('auth')->name('medicines.edit');
Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->middleware('auth')->name('medicines.show');

Route::post('medicines', [MedicineController::class, 'store'])->middleware('auth')->name('medicines.store');
Route::put('medicines/{medicine}', [MedicineController::class, 'update'])->middleware('auth')->name('medicines.update');
Route::delete('medicines/{medicine}', [MedicineController::class, 'destroy'])->middleware('auth')->name('medicines.destroy');

// Shelve Routes
Route::get('shelves/create', [ShelveController::class, 'create'])->middleware('auth')->name('shelves.create');
Route::get('shelves', [ShelveController::class, 'index'])->middleware('auth')->name('shelves.index');
Route::get('shelves/edit/{shelve}', [ShelveController::class, 'edit'])->middleware('auth')->name('shelves.edit');
Route::get('shelves/{shelve}', [ShelveController::class, 'show'])->middleware('auth')->name('shelves.show');

Route::post('shelves', [ShelveController::class, 'store'])->middleware('auth')->name('shelves.store');
Route::put('shelves/{shelve}', [ShelveController::class, 'update'])->middleware('auth')->name('shelves.update');
Route::delete('shelves/{shelve}', [ShelveController::class, 'destroy'])->middleware('auth')->name('shelves.destroy');

// Manufacturer Routes
Route::get('manufacturers/create', [ManufacturerController::class, 'create'])->middleware('auth')->name('manufacturers.create');
Route::get('manufacturers', [ManufacturerController::class, 'index'])->middleware('auth')->name('manufacturers.index');
Route::get('manufacturers/edit/{manufacturer}', [ManufacturerController::class, 'edit'])->middleware('auth')->name('manufacturers.edit');
Route::get('manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])->middleware('auth')->name('manufacturers.show');

Route::post('manufacturers', [ManufacturerController::class, 'store'])->middleware('auth')->name('manufacturers.store');
Route::put('manufacturers/{manufacturer}', [ManufacturerController::class, 'update'])->middleware('auth')->name('manufacturers.update');
Route::delete('manufacturers/{manufacturer}', [ManufacturerController::class, 'destroy'])->middleware('auth')->name('manufacturers.destroy');
