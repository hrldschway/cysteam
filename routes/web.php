<?php

use App\Http\Controllers\AgencyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ShelveController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierItemController;
use App\Http\Controllers\SupplierProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderItemController;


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

// Manufacturer Routes
Route::get('customers/create', [CustomerController::class, 'create'])->middleware('auth')->name('customers.create');
Route::get('customers', [CustomerController::class, 'index'])->middleware('auth')->name('customers.index');
Route::get('customers/edit/{customer}', [CustomerController::class, 'edit'])->middleware('auth')->name('customers.edit');
Route::get('customers/{customer}', [CustomerController::class, 'show'])->middleware('auth')->name('customers.show');

Route::post('customers', [CustomerController::class, 'store'])->middleware('auth')->name('customers.store');
Route::put('customers/{customer}', [CustomerController::class, 'update'])->middleware('auth')->name('customers.update');
Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->middleware('auth')->name('customers.destroy');

// Suppliers Routes
Route::get('suppliers/create', [SupplierController::class, 'create'])->middleware('auth')->name('suppliers.create');
Route::get('suppliers', [SupplierController::class, 'index'])->middleware('auth')->name('suppliers.index');
Route::get('suppliers/edit/{supplier}', [SupplierController::class, 'edit'])->middleware('auth')->name('suppliers.edit');
Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('auth')->name('suppliers.show');

Route::post('suppliers', [SupplierController::class, 'store'])->middleware('auth')->name('suppliers.store');
Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('auth')->name('suppliers.update');
Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->middleware('auth')->name('suppliers.destroy');
Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->middleware('auth')->name('suppliers.destroy');

// Agency Routes
Route::get('agencies/create', [AgencyController::class, 'create'])->middleware('auth')->name('agencies.create');
Route::get('agencies', [AgencyController::class, 'index'])->middleware('auth')->name('agencies.index');
Route::get('agencies/edit/{agency}', [AgencyController::class, 'edit'])->middleware('auth')->name('agencies.edit');
Route::get('agencies/{agency}', [AgencyController::class, 'show'])->middleware('auth')->name('agencies.show');

Route::post('agencies', [AgencyController::class, 'store'])->middleware('auth')->name('agencies.store');
Route::put('agencies/{agency}', [AgencyController::class, 'update'])->middleware('auth')->name('agencies.update');
Route::delete('agencies/{agency}', [AgencyController::class, 'destroy'])->middleware('auth')->name('agencies.destroy');

// Suppliers Routes
Route::get('inventories/create', [InventoryController::class, 'create'])->middleware('auth')->name('inventories.create');
Route::get('inventories', [InventoryController::class, 'index'])->middleware('auth')->name('inventories.index');
Route::get('inventories/edit/{inventory}', [InventoryController::class, 'edit'])->middleware('auth')->name('inventories.edit');
Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->middleware('auth')->name('inventories.show');

Route::post('inventories', [InventoryController::class, 'store'])->middleware('auth')->name('inventories.store');
Route::put('inventories/{inventory}', [InventoryController::class, 'update'])->middleware('auth')->name('inventories.update');
Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy'])->middleware('auth')->name('inventories.destroy');

// Supplier Product Routes
Route::get('supplier_products/create', [SupplierProductController::class, 'create'])->middleware('auth')->name('supplier_products.create');
Route::get('supplier_products', [SupplierProductController::class, 'index'])->middleware('auth')->name('supplier_products.index');
Route::get('supplier_products/edit/{supplier_product}', [SupplierProductController::class, 'edit'])->middleware('auth')->name('supplier_products.edit');
Route::get('supplier_products/{supplier_product}', [SupplierProductController::class, 'show'])->middleware('auth')->name('supplier_products.show');

Route::post('supplier_products', [SupplierProductController::class, 'store'])->middleware('auth')->name('supplier_products.store');
Route::put('supplier_products/{supplier_product}', [SupplierProductController::class, 'update'])->middleware('auth')->name('supplier_products.update');
Route::delete('supplier_products/{supplier_product}', [SupplierProductController::class, 'destroy'])->middleware('auth')->name('supplier_products.destroy');

// Supplier Item Routes
Route::get('suppliers/{supplier}/supplier-items/create', [SupplierItemController::class, 'create'])->middleware('auth')->name('supplierItems.create');
Route::post('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'store'])->middleware('auth')->name('supplierItems.store');
Route::get('suppliers/{supplier}/supplier-items/edit/{supplierItem}', [SupplierItemController::class, 'edit'])->middleware('auth')->name('supplierItems.edit');
Route::put('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'update'])->middleware('auth')->name('supplierItems.update');
Route::delete('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'destroy'])->middleware('auth')->name('supplierItems.destroy');
Route::get('suppliers-items/filterSupplier', [SupplierItemController::class, 'filterSupplier'])->middleware('auth')->name('supplierItems.filterSuppliers');

// Purchase Order Routes
Route::get('purchase-orders/create', [PurchaseOrderController::class, 'create'])->middleware('auth')->name('purchaseOrders.create');
Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->middleware('auth')->name('purchaseOrders.store');
Route::get('purchase-orders/edit/{purchaseOrder}', [PurchaseOrderController::class, 'edit'])->middleware('auth')->name('purchaseOrders.edit');
Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->middleware('auth')->name('purchaseOrders.update');
Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->middleware('auth')->name('purchaseOrders.index');
Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->middleware('auth')->name('purchaseOrders.show');
Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->middleware('auth')->name('purchaseOrders.destroy');

// Purchase Order Item Routes
Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/create', [PurchaseOrderItemController::class, 'create'])->middleware('auth')->name('purchaseOrderItems.create');
Route::post('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'store'])->middleware('auth')->name('purchaseOrderItems.store');
Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/edit/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'edit'])->middleware('auth')->name('purchaseOrderItems.edit');
Route::put('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'update'])->middleware('auth')->name('purchaseOrderItems.update');
Route::delete('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'destroy'])->middleware('auth')->name('purchaseOrderItems.destroy');
