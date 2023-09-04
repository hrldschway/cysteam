<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;

/**
     * Routes for loans
     * 
     * @return route
     */
    Route::name('assets.')->group(function () {
        Route::get('assets', [AssetController::class, 'index'])->name('index');
        Route::get('assets/categories', [AssetController::class, 'categories'])->name('categories');
        Route::get('assets/locations', [AssetController::class, 'locations'])->name('locations');
        Route::get('assets/locations/departments', [AssetController::class, 'departments'])->name('departments');
        Route::get('assets/asset-categories-select', [AssetController::class, 'assetCategories'])->name('assetCategories');
        Route::get('assets/asset-locations-select', [AssetController::class, 'assetLocations'])->name('assetLocations');
        Route::get('assets/employees', [AssetController::class, 'employees'])->name('employees');
        Route::get('assets/{asset}', [AssetController::class, 'show'])->name('show');
        Route::get('assets/categories/{assetCategory}', [AssetController::class, 'categoryDetails'])->name('categoryDetails');
        Route::get('assets/locations/{assetLocation}', [AssetController::class, 'locationDetails'])->name('locationDetails');
        Route::get('assets/{asset}/maintenances/{assetMaintenance}', [AssetController::class, 'maintenanceDetails'])->name('maintenanceDetails');
        Route::get('assets/{asset}/expenses/{expense}', [AssetController::class, 'expenseDetails'])->name('expenseDetails');
    });
