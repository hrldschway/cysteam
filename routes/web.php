<?php

use App\Http\Controllers\AgencyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ShelveController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierItemController;
use App\Http\Controllers\SupplierProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderItemController;
use App\Http\Controllers\WaybillController;
use App\Http\Controllers\AgencyProjectController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\AttachLabelControlller;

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
Route::get('municipalities/addProject', [MedicineController::class, 'addProject'])->middleware('auth')->name('municipalities.addproject');
Route::get('municipalities/{municipality}', [MunicipalityController::class, 'show'])->middleware('auth')->name('municipalities.show');

Route::post('municipalities', [MunicipalityController::class, 'store'])->middleware('auth')->name('municipalities.store');
Route::put('municipalities/{municipality}', [MunicipalityController::class, 'update'])->middleware('auth')->name('municipalities.update');
Route::delete('municipalities/{municipality}', [MunicipalityController::class, 'destroy'])->middleware('auth')->name('municipalities.destroy');
// Medicines Routes
Route::get('medicines/create', [MedicineController::class, 'create'])->middleware('auth')->name('medicines.create');
Route::get('medicines', [MedicineController::class, 'index'])->middleware('auth')->name('medicines.index');
Route::get('medicines/edit/{medicine}', [MedicineController::class, 'edit'])->middleware('auth')->name('medicines.edit');
Route::get('medicines/{medicine}/label/attach', [MedicineController::class, 'attachLabelForm'])->middleware('auth')->name('medicines.attachLabelForm');
Route::get('medicines/{medicine}/supplier/attach', [MedicineController::class, 'attachSupplierForm'])->middleware('auth')->name('medicines.attachSupplierForm');
Route::get('medicines/{medicine}/manufacturer/attach', [MedicineController::class, 'attachManufacturerForm'])->middleware('auth')->name('medicines.attachManufacturerForm');

Route::get('medicines/add-inventory', [MedicineController::class, 'addInventory'])->middleware('auth')->name('medicines.addInventory');
Route::get('medicines/add-supplier', [MedicineController::class, 'addSupplier'])->middleware('auth')->name('medicines.addSupplier');
Route::get('medicines/add-manufacturer', [MedicineController::class, 'addManufacturer'])->middleware('auth')->name('medicines.addManufacturer');
Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->middleware('auth')->name('medicines.show');

Route::post('medicines', [MedicineController::class, 'store'])->middleware('auth')->name('medicines.store');
Route::post('medicines/{medicine}/label', [MedicineController::class, 'attachLabelStore'])->middleware('auth')->name('medicines.attachLabelStore');
Route::post('medicines/{medicine}/supplier', [MedicineController::class, 'attachSupplierStore'])->middleware('auth')->name('medicines.attachSupplierStore');
Route::post('medicines/{medicine}/manufacturer', [MedicineController::class, 'attachManufacturerStore'])->middleware('auth')->name('medicines.attachManufacturerStore');
Route::put('medicines/{medicine}', [MedicineController::class, 'update'])->middleware('auth')->name('medicines.update');
Route::delete('medicines/{medicine}', [MedicineController::class, 'destroy'])->middleware('auth')->name('medicines.destroy');
Route::delete('medicines/{medicine}/label/{label}/detach', [MedicineController::class, 'detachLabel'])->middleware('auth')->name('medicines.detachLabel');
Route::delete('medicines/{medicine}/supplier/{supplier}/detach', [MedicineController::class, 'detachSupplier'])->middleware('auth')->name('medicines.detachSupplier');
Route::delete('medicines/{medicine}/manufacturer/{manufacturer}/detach', [MedicineController::class, 'detachManufacturer'])->middleware('auth')->name('medicines.detachManufacturer');

// Shelve Routes
Route::get('shelves/create', [ShelveController::class, 'create'])->middleware('auth')->name('shelves.create');
Route::get('shelves', [ShelveController::class, 'index'])->middleware('auth')->name('shelves.index');
Route::get('shelves/edit/{shelve}', [ShelveController::class, 'edit'])->middleware('auth')->name('shelves.edit');
Route::get('shelves/{shelve}', [ShelveController::class, 'show'])->middleware('auth')->name('shelves.show');
Route::get('shelves/{shelve}/inventory/attach', [ShelveController::class, 'attachInventoryForm'])->middleware('auth')->name('shelves.attachInventoryForm');

Route::post('shelves', [ShelveController::class, 'store'])->middleware('auth')->name('shelves.store');
Route::post('shelves/{shelve}/inventory', [ShelveController::class, 'attachInventoryStore'])->middleware('auth')->name('shelves.attachInventoryStore');
Route::put('shelves/{shelve}', [ShelveController::class, 'update'])->middleware('auth')->name('shelves.update');
Route::delete('shelves/{shelve}', [ShelveController::class, 'destroy'])->middleware('auth')->name('shelves.destroy');
Route::delete('shelves/{shelve}/inventory/{inventory}/detach', [ShelveController::class, 'detachInventory'])->middleware('auth')->name('shelves.detachInventory');

// Manufacturer Routes
Route::get('manufacturers/create', [ManufacturerController::class, 'create'])->middleware('auth')->name('manufacturers.create');
Route::get('manufacturers', [ManufacturerController::class, 'index'])->middleware('auth')->name('manufacturers.index');
Route::get('manufacturers/edit/{manufacturer}', [ManufacturerController::class, 'edit'])->middleware('auth')->name('manufacturers.edit');
Route::get('manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])->middleware('auth')->name('manufacturers.show');
Route::get('manufacturers/{manufacturer}/medicine/attach', [ManufacturerController::class, 'attachMedicineForm'])->middleware('auth')->name('manufacturers.attachMedicineForm');

Route::post('manufacturers', [ManufacturerController::class, 'store'])->middleware('auth')->name('manufacturers.store');
Route::post('manufacturers/{manufacturer}/medicine', [ManufacturerController::class, 'attachMedicineStore'])->middleware('auth')->name('manufacturers.attachMedicineStore');
Route::put('manufacturers/{manufacturer}', [ManufacturerController::class, 'update'])->middleware('auth')->name('manufacturers.update');
Route::delete('manufacturers/{manufacturer}', [ManufacturerController::class, 'destroy'])->middleware('auth')->name('manufacturers.destroy');
Route::delete('manufacturers/{manufacturer}/medicine/{medicine}/detach', [ManufacturerController::class, 'detachMedicine'])->middleware('auth')->name('manufacturers.detachMedicine');

// Customer Routes
Route::get('customers/create', [CustomerController::class, 'create'])->middleware('auth')->name('customers.create');
Route::get('customers', [CustomerController::class, 'index'])->middleware('auth')->name('customers.index');
Route::get('customers/edit/{customer}', [CustomerController::class, 'edit'])->middleware('auth')->name('customers.edit');
Route::get('customers/{customer}', [CustomerController::class, 'show'])->middleware('auth')->name('customers.show');
Route::get('customers/{customer}/purchase-order/attach', [CustomerController::class, 'attachPurchaseOrderForm'])->middleware('auth')->name('customers.attachPurchaseOrderForm');

Route::post('customers', [CustomerController::class, 'store'])->middleware('auth')->name('customers.store');
Route::post('customers/{customer}/purchase-order', [CustomerController::class, 'attachPurchaseOrderStore'])->middleware('auth')->name('customers.attachPurchaseOrderStore');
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

// Inventory Routes
Route::get('inventories/create', [InventoryController::class, 'create'])->middleware('auth')->name('inventories.create');
Route::get('inventories', [InventoryController::class, 'index'])->middleware('auth')->name('inventories.index');
Route::get('inventories/medicine/{medicine}', [InventoryController::class, 'medicine'])->middleware('auth')->name('inventories.medicine');
Route::get('inventories/edit/{inventory}', [InventoryController::class, 'edit'])->middleware('auth')->name('inventories.edit');
Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->middleware('auth')->name('inventories.show');
Route::get('inventories/{inventory}/lot/attach', [InventoryController::class, 'attachLotForm'])->middleware('auth')->name('inventories.attachLotForm');
Route::get('inventories/{inventory}/shelve/attach', [InventoryController::class, 'attachShelveForm'])->middleware('auth')->name('inventories.attachShelveForm');
Route::get('inventories/{inventory}/waybill/attach', [InventoryController::class, 'attachWaybillForm'])->middleware('auth')->name('inventories.attachWaybillForm');

Route::post('inventories', [InventoryController::class, 'store'])->middleware('auth')->name('inventories.store');
Route::post('inventories/{inventory}/lot', [InventoryController::class, 'attachLotStore'])->middleware('auth')->name('inventories.attachLotStore');
Route::post('inventories/{inventory}/shelve', [InventoryController::class, 'attachShelveStore'])->middleware('auth')->name('inventories.attachShelveStore');
Route::post('inventories/{inventory}/waybill', [InventoryController::class, 'attachWaybillStore'])->middleware('auth')->name('inventories.attachWaybillStore');
Route::put('inventories/{inventory}', [InventoryController::class, 'update'])->middleware('auth')->name('inventories.update');
Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy'])->middleware('auth')->name('inventories.destroy');
Route::delete('inventories/{inventory}/lot/{lot}/detach', [InventoryController::class, 'detachLot'])->middleware('auth')->name('inventories.detachLot');
Route::delete('inventories/{inventory}/shelve/{shelve}/detach', [InventoryController::class, 'detachShelve'])->middleware('auth')->name('inventories.detachShelve');
Route::delete('inventories/{inventory}/waybill/{waybill}/detach', [InventoryController::class, 'detachWaybill'])->middleware('auth')->name('inventories.detachWaybill');


// Lot Routes
Route::get('lots/create', [LotController::class, 'create'])->middleware('auth')->name('lots.create');
Route::get('lots', [LotController::class, 'index'])->middleware('auth')->name('lots.index');
Route::get('lots/edit/{lot}', [LotController::class, 'edit'])->middleware('auth')->name('lots.edit');
Route::get('lots/{lot}', [LotController::class, 'show'])->middleware('auth')->name('lots.show');

Route::post('lots', [LotController::class, 'store'])->middleware('auth')->name('lots.store');
Route::put('lots/{lot}', [LotController::class, 'update'])->middleware('auth')->name('lots.update');
Route::delete('lots/{lot}', [LotController::class, 'destroy'])->middleware('auth')->name('lots.destroy');

// Supplier Product Routes
Route::get('supplier-products/create', [SupplierProductController::class, 'create'])->middleware('auth')->name('supplierProducts.create');
Route::get('supplier-products', [SupplierProductController::class, 'index'])->middleware('auth')->name('supplierProducts.index');
Route::get('supplier-products/edit/{supplier_product}', [SupplierProductController::class, 'edit'])->middleware('auth')->name('supplierProducts.edit');
Route::get('supplier-products/{supplier_product}', [SupplierProductController::class, 'show'])->middleware('auth')->name('supplierProducts.show');

Route::post('supplier-products', [SupplierProductController::class, 'store'])->middleware('auth')->name('supplierProducts.store');
Route::put('supplier-products/{supplier_product}', [SupplierProductController::class, 'update'])->middleware('auth')->name('supplierProducts.update');
Route::delete('supplier-products/{supplier_product}', [SupplierProductController::class, 'destroy'])->middleware('auth')->name('supplierProducts.destroy');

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

// Labels Route
Route::get('labels/create', [LabelController::class, 'create'])->middleware('auth')->name('labels.create');
Route::get('labels', [LabelController::class, 'index'])->middleware('auth')->name('labels.index');
Route::get('labels/edit/{label}', [LabelController::class, 'edit'])->middleware('auth')->name('labels.edit');
Route::get('labels/{label}', [LabelController::class, 'show'])->middleware('auth')->name('labels.show');
Route::get('labels/{label}/medicine/attach', [LabelController::class, 'attachMedicineForm'])->middleware('auth')->name('labels.attachMedicineForm');

Route::post('labels', [LabelController::class, 'store'])->middleware('auth')->name('labels.store');
Route::post('labels/{label}/medicine', [LabelController::class, 'attachMedicineStore'])->middleware('auth')->name('labels.attachMedicineStore');
Route::put('labels/{label}', [LabelController::class, 'update'])->middleware('auth')->name('labels.update');
Route::delete('labels/{label}', [LabelController::class, 'destroy'])->middleware('auth')->name('labels.destroy');
Route::delete('labels/{label}/medicines/{medicine}/detach', [LabelController::class, 'detachMedicine'])->middleware('auth')->name('labels.detachMedicine');

// Waybill Routes
Route::get('waybills/create', [WaybillController::class, 'create'])->middleware('auth')->name('waybills.create');
Route::get('waybills', [WaybillController::class, 'index'])->middleware('auth')->name('waybills.index');
Route::get('waybills/edit/{waybill}', [WaybillController::class, 'edit'])->middleware('auth')->name('waybills.edit');
Route::get('waybills/{waybill}', [WaybillController::class, 'show'])->middleware('auth')->name('waybills.show');

Route::post('waybills', [WaybillController::class, 'store'])->middleware('auth')->name('waybills.store');
Route::put('waybills/{waybill}', [WaybillController::class, 'update'])->middleware('auth')->name('waybills.update');
Route::delete('waybills/{waybill}', [WaybillController::class, 'destroy'])->middleware('auth')->name('waybills.destroy');

// Agency Projects Routes
Route::get('agency-projects/create', [AgencyProjectController::class, 'create'])->middleware('auth')->name('agencyProjects.create');
Route::get('agency-project/filterAgencies', [AgencyProjectController::class, 'filterAgencies'])->middleware('auth')->name('agencyProjects.filterAgencies');
Route::get('agency-projects', [AgencyProjectController::class, 'index'])->middleware('auth')->name('agencyProjects.index');
Route::get('agency-projects/edit/{agencyProject}', [AgencyProjectController::class, 'edit'])->middleware('auth')->name('agencyProjects.edit');
Route::get('agency-projects/addPurchaseOrder', [MedicineController::class, 'addPurchaseOrder'])->middleware('auth')->name('agencyProjects.addPurchaseOrder');
Route::get('agency-projects/{agencyProject}', [AgencyProjectController::class, 'show'])->middleware('auth')->name('agencyProjects.show');
Route::get('agency-projects/{agencyProject}/purchase-order/attach', [AgencyProjectController::class, 'attachPurchaseOrderForm'])->middleware('auth')->name('agencyProjects.attachPurchaseOrderForm');

Route::post('agency-projects', [AgencyProjectController::class, 'store'])->middleware('auth')->name('agencyProjects.store');
Route::post('agency-projects/{agencyProject}/purchase-order', [AgencyProjectController::class, 'attachPurchaseOrderStore'])->middleware('auth')->name('agencyProjects.attachPurchaseOrderStore');
Route::put('agency-projects/{agencyProject}', [AgencyProjectController::class, 'update'])->middleware('auth')->name('agencyProjects.update');
Route::delete('agency-projects/{agencyProject}', [AgencyProjectController::class, 'destroy'])->middleware('auth')->name('agencyProjects.destroy');
Route::delete('agency-projects/{agencyProject}/purchase-order/{purchaserOrder}/detach', [AgencyProjectController::class, 'detachPurchaseOrder'])->middleware('auth')->name('agencyProjects.detachPurchaseOrder');

// Package Routes
Route::get('packages/create', [PackageController::class, 'create'])->middleware('auth')->name('packages.create');
Route::get('packages', [PackageController::class, 'index'])->middleware('auth')->name('packages.index');
Route::get('packages/edit/{package}', [PackageController::class, 'edit'])->middleware('auth')->name('packages.edit');
Route::get('packages/{package}', [PackageController::class, 'show'])->middleware('auth')->name('packages.show');

Route::post('packages', [PackageController::class, 'store'])->middleware('auth')->name('packages.store');
Route::put('packages/{package}', [PackageController::class, 'update'])->middleware('auth')->name('packages.update');
Route::delete('packages/{package}', [PackageController::class, 'destroy'])->middleware('auth')->name('packages.destroy');
