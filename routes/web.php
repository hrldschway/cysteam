<?php

use App\Http\Controllers\AgencyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\TruckingController;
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
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\PurchaseRequestItemController;
use App\Http\Controllers\WaybillController;
use App\Http\Controllers\AgencyProjectController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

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

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return redirect()->route('dashboard');
})->name('dashboard');

Route::group(['middleware' => ['auth']], function () {

    // Route::get('/', function () {
    //     return view('dashboard');
    // });

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


    Route::name('truckings.')->group(function() {
        Route::get('truckings', [TruckingController::class, 'index'])->name('index');
        Route::get('truckings/{cart}', [TruckingController::class, 'show'])->name('show');
    });

    /**
     * Routes for municipalities.
     *
     * @return route
     */
    Route::name('municipalities.')->group(function () {
        Route::get('municipalities', [MunicipalityController::class, 'index'])->name('index');
        Route::get('municipalities/create', [MunicipalityController::class, 'create'])->name('create');
        Route::get('municipalities/edit/{municipality}', [MunicipalityController::class, 'edit'])->name('edit');
        Route::get('municipalities/{municipality}', [MunicipalityController::class, 'show'])->name('show');

        Route::post('municipalities', [MunicipalityController::class, 'store'])->name('store');

        Route::put('municipalities/{municipality}', [MunicipalityController::class, 'update'])->name('update');

        Route::delete('municipalities/{municipality}', [MunicipalityController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for medicines.
     *
     * @return route
     */
    Route::name('medicines.')->group(function () {
        Route::get('medicines', [MedicineController::class, 'index'])->name('index');
        Route::get('medicines/create', [MedicineController::class, 'create'])->name('create');
        Route::get('medicines/export', [MedicineController::class, 'export'])->name('export');
        Route::get('medicines/import', [MedicineController::class, 'importForm'])->name('importForm');
        Route::get('medicines/edit/{medicine}', [MedicineController::class, 'edit'])->name('edit');
        Route::get('medicines/{medicine}', [MedicineController::class, 'show'])->name('show');
        Route::get('medicines/{medicine}/label/attach', [MedicineController::class, 'attachLabelForm'])->name('attachLabelForm');
        Route::get('medicines/{medicine}/supplier/attach', [MedicineController::class, 'attachSupplierForm'])->name('attachSupplierForm');
        Route::get('medicines/{medicine}/manufacturer/attach', [MedicineController::class, 'attachManufacturerForm'])->name('attachManufacturerForm');

        Route::post('medicines', [MedicineController::class, 'store'])->name('store');
        Route::post('medicines/import', [MedicineController::class, 'import'])->name('import');
        Route::post('medicines/{medicine}/label', [MedicineController::class, 'attachLabelStore'])->name('attachLabelStore');
        Route::post('medicines/{medicine}/supplier', [MedicineController::class, 'attachSupplierStore'])->name('attachSupplierStore');
        Route::post('medicines/{medicine}/manufacturer', [MedicineController::class, 'attachManufacturerStore'])->name('attachManufacturerStore');

        Route::put('medicines/{medicine}', [MedicineController::class, 'update'])->name('update');

        Route::delete('medicines/{medicine}', [MedicineController::class, 'destroy'])->name('destroy');
        Route::delete('medicines/{medicine}/label/{label}/detach', [MedicineController::class, 'detachLabel'])->name('detachLabel');
        Route::delete('medicines/{medicine}/supplier/{supplier}/detach', [MedicineController::class, 'detachSupplier'])->name('detachSupplier');
        Route::delete('medicines/{medicine}/manufacturer/{manufacturer}/detach', [MedicineController::class, 'detachManufacturer'])->name('detachManufacturer');
    });

    /**
     * Routes for shelves.
     *
     * @return route
     */
    Route::name('shelves.')->group(function () {
        Route::get('shelves', [ShelveController::class, 'index'])->name('index');
        Route::get('shelves/create', [ShelveController::class, 'create'])->name('create');
        Route::get('shelves/edit/{shelve}', [ShelveController::class, 'edit'])->name('edit');
        Route::get('shelves/{shelve}', [ShelveController::class, 'show'])->name('show');
        Route::get('shelves/{shelve}/inventory/attach', [ShelveController::class, 'attachInventoryForm'])->name('attachInventoryForm');

        Route::post('shelves', [ShelveController::class, 'store'])->name('store');
        Route::post('shelves/{shelve}/inventory', [ShelveController::class, 'attachInventoryStore'])->name('attachInventoryStore');

        Route::put('shelves/{shelve}', [ShelveController::class, 'update'])->name('update');

        Route::delete('shelves/{shelve}', [ShelveController::class, 'destroy'])->name('destroy');
        Route::delete('shelves/{shelve}/inventory/{inventory}/detach', [ShelveController::class, 'detachInventory'])->name('detachInventory');
    });

    /**
     * Routes of manufacturers.
     *
     * @return route
     */
    Route::name('manufacturers.')->group(function () {
        Route::get('manufacturers', [ManufacturerController::class, 'index'])->name('index');
        Route::get('manufacturers/create', [ManufacturerController::class, 'create'])->name('create');
        Route::get('manufacturers/edit/{manufacturer}', [ManufacturerController::class, 'edit'])->name('edit');
        Route::get('manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])->name('show');
        Route::get('manufacturers/{manufacturer}/medicine/attach', [ManufacturerController::class, 'attachMedicineForm'])->name('attachMedicineForm');

        Route::post('manufacturers', [ManufacturerController::class, 'store'])->name('store');
        Route::post('manufacturers/{manufacturer}/medicine', [ManufacturerController::class, 'attachMedicineStore'])->name('attachMedicineStore');

        Route::put('manufacturers/{manufacturer}', [ManufacturerController::class, 'update'])->name('update');

        Route::delete('manufacturers/{manufacturer}', [ManufacturerController::class, 'destroy'])->name('destroy');
        Route::delete('manufacturers/{manufacturer}/medicine/{medicine}/detach', [ManufacturerController::class, 'detachMedicine'])->name('detachMedicine');
    });

    /**
     * Routes for customers.
     *
     * @return route
     */
    Route::name('customers.')->group(function () {
        Route::get('customers', [CustomerController::class, 'index'])->name('index');
        Route::get('customers/create', [CustomerController::class, 'create'])->name('create');
        Route::get('customers/edit/{customer}', [CustomerController::class, 'edit'])->name('edit');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('customers/{customer}/purchase-order/attach', [CustomerController::class, 'attachPurchaseOrderForm'])->name('attachPurchaseOrderForm');

        Route::post('customers', [CustomerController::class, 'store'])->name('store');
        Route::post('customers/{customer}/purchase-order', [CustomerController::class, 'attachPurchaseOrderStore'])->name('attachPurchaseOrderStore');

        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('update');

        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for suppliers.
     *
     * @return route
     */
    Route::name('suppliers.')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index'])->name('index');
        Route::get('suppliers/create', [SupplierController::class, 'create'])->name('create');
        Route::get('suppliers/edit/{supplier}', [SupplierController::class, 'edit'])->name('edit');
        Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->name('show');
        Route::get('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderForm'])->name('attachPurchaseOrderForm');

        Route::post('suppliers', [SupplierController::class, 'store'])->name('store');
        Route::post('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderStore'])->name('attachPurchaseOrderStore');

        Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->name('update');

        Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
        Route::delete('suppliers/{supplier}/purchase-order/{purchaseOrder}/detach', [SupplierController::class, 'detachPurchaseOrder'])->name('detachPurchaseOrder');
    });

    /**
     * Routes for agencies.
     *
     * @return route
     */
    Route::name('agencies.')->group(function () {
        Route::get('agencies', [AgencyController::class, 'index'])->name('index');
        Route::get('agencies/create', [AgencyController::class, 'create'])->name('create');
        Route::get('agencies/edit/{agency}', [AgencyController::class, 'edit'])->name('edit');
        Route::get('agencies/{agency}', [AgencyController::class, 'show'])->name('show');

        Route::post('agencies', [AgencyController::class, 'store'])->name('store');

        Route::put('agencies/{agency}', [AgencyController::class, 'update'])->name('update');

        Route::delete('agencies/{agency}', [AgencyController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for inventories.
     *
     * @return route
     */
    Route::name('inventories.')->group(function () {
        Route::get('inventories', [InventoryController::class, 'index'])->name('index');
        Route::get('inventories/valuation', [InventoryController::class, 'valuation'])->name('valuation');
        Route::get('inventories/valuation/{medicine}', [InventoryController::class, 'valuationDetails'])->name('valuationDetails');
        Route::get('inventories/create', [InventoryController::class, 'create'])->name('create');
        Route::get('inventories/edit/{inventory}', [InventoryController::class, 'edit'])->name('edit');
        Route::get('inventories/medicine/{medicine}', [InventoryController::class, 'medicine'])->name('medicine');
        Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->name('show');
        Route::get('inventories/{inventory}/lot/attach', [InventoryController::class, 'attachLotForm'])->name('attachLotForm');
        Route::get('inventories/{inventory}/shelve/attach', [InventoryController::class, 'attachShelveForm'])->name('attachShelveForm');
        Route::get('inventories/{inventory}/waybill/attach', [InventoryController::class, 'attachWaybillForm'])->name('attachWaybillForm');

        Route::post('inventories', [InventoryController::class, 'store'])->name('store');
        Route::post('inventories/{inventory}/lot', [InventoryController::class, 'attachLotStore'])->name('attachLotStore');
        Route::post('inventories/{inventory}/shelve', [InventoryController::class, 'attachShelveStore'])->name('attachShelveStore');
        Route::post('inventories/{inventory}/waybill', [InventoryController::class, 'attachWaybillStore'])->name('attachWaybillStore');

        Route::put('inventories/{inventory}', [InventoryController::class, 'update'])->name('update');

        Route::delete('inventories/{inventory}', [InventoryController::class, 'destroy'])->name('destroy');
        Route::delete('inventories/{inventory}/lot/{lot}/detach', [InventoryController::class, 'detachLot'])->name('detachLot');
        Route::delete('inventories/{inventory}/shelve/{shelve}/detach', [InventoryController::class, 'detachShelve'])->name('detachShelve');
        Route::delete('inventories/{inventory}/waybill/{waybill}/detach', [InventoryController::class, 'detachWaybill'])->name('detachWaybill');
    });

    /**
     * Routes for lots.
     *
     * @return route
     */
    Route::name('lots.')->group(function () {
        Route::get('lots', [LotController::class, 'index'])->name('index');
        Route::get('lots/expirations', [LotController::class, 'expiration'])->name('expiration');
        Route::get('lots/create', [LotController::class, 'create'])->name('create');
        Route::get('lots/edit/{lot}', [LotController::class, 'edit'])->name('edit');
        Route::get('lots/{lot}', [LotController::class, 'show'])->name('show');

        Route::post('lots', [LotController::class, 'store'])->name('store');

        Route::put('lots/{lot}', [LotController::class, 'update'])->name('update');

        Route::delete('lots/{lot}', [LotController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for supplier items.
     *
     * @return route
     */
    Route::name('supplierItems.')->group(function () {
        Route::get('suppliers-items/filterSupplier', [SupplierItemController::class, 'filterSupplier'])->name('filterSuppliers');
        Route::get('suppliers/{supplier}/supplier-items/create', [SupplierItemController::class, 'create'])->name('create');
        Route::get('suppliers/{supplier}/supplier-items/edit/{supplierItem}', [SupplierItemController::class, 'edit'])->name('edit');

        Route::post('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'store'])->name('store');

        Route::put('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'update'])->name('update');

        Route::delete('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchase requests.
     *
     * @return route
     */
    Route::name('purchaseRequests.')->group(function () {
        Route::get('purchase-requests/create', [PurchaseRequestController::class, 'create'])->name('create');
        Route::get('purchase-requests/edit/{purchaseRequest}', [PurchaseRequestController::class, 'edit'])->name('edit');
        Route::get('purchase-requests/state/{state}', [PurchaseRequestController::class, 'index'])->name('index');
        Route::get('purchase-requests/{purchaseRequest}/comment', [PurchaseRequestController::class, 'comment'])->name('comment');
        Route::get('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'show'])->name('show');

        Route::post('purchase-requests', [PurchaseRequestController::class, 'store'])->name('store');
        Route::post('purchase-requests/approve/{purchaseRequest}', [PurchaseRequestController::class, 'approve'])->name('approve');
        Route::post('purchase-requests/reject/{purchaseRequest}', [PurchaseRequestController::class, 'reject'])->name('reject');

        Route::post('purchase-requests/review/{purchaseRequest}', [PurchaseRequestController::class, 'review'])->name('review');

        Route::put('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'update'])->name('update');

        Route::delete('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchase request items.
     *
     * @return route
     */
    Route::name('purchaseRequestItems.')->group(function () {
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/create', [PurchaseRequestItemController::class, 'create'])->name('create');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/edit/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'edit'])->name('edit');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'show'])->name('show');

        Route::post('purchase-requests/{purchaseRequest}/purchase-request-items', [PurchaseRequestItemController::class, 'store'])->name('store');

        Route::put('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'update'])->name('update');

        Route::delete('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchase orders.
     *
     * @return route
     */
    Route::name('purchaseOrders.')->group(function () {
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->name('index');
        Route::get('purchase-orders/create', [PurchaseOrderController::class, 'create'])->name('create');
        Route::get('purchase-orders/state/{state}', [PurchaseOrderController::class, 'index'])->name('index');
        Route::get('purchase-orders/edit/{purchaseOrder}', [PurchaseOrderController::class, 'edit'])->name('edit');
        Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
        Route::get('purchase-orders/{purchaseOrder}/checkout', [PurchaseOrderController::class, 'checkout'])->name('checkout');

        Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->name('store');
        Route::post('purchase-orders/in-progress/{purchaseOrder}', [PurchaseOrderController::class, 'inProgress'])->name('inProgress');


        Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('update');

        Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchase order items.
     *
     * @return route
     */
    Route::name('purchaseOrderItems.')->group(function () {
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/create', [PurchaseOrderItemController::class, 'create'])->name('create');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/edit/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'edit'])->name('edit');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'show'])->name('show');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'comment'])->name('comment');

        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'store'])->name('store');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'commentStore'])->name('commentStore');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/completed', [PurchaseOrderItemController::class, 'completed'])->name('completed');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/pending', [PurchaseOrderItemController::class, 'pending'])->name('pending');

        Route::put('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'update'])->name('update');

        Route::delete('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for labels.
     *
     * @return route
     */
    Route::name('labels.')->group(function () {
        Route::get('labels', [LabelController::class, 'index'])->name('index');
        Route::get('labels/create', [LabelController::class, 'create'])->name('create');
        Route::get('labels/edit/{label}', [LabelController::class, 'edit'])->name('edit');
        Route::get('labels/{label}', [LabelController::class, 'show'])->name('show');
        Route::get('labels/{label}/medicine/attach', [LabelController::class, 'attachMedicineForm'])->name('attachMedicineForm');

        Route::post('labels', [LabelController::class, 'store'])->name('store');
        Route::post('labels/{label}/medicine', [LabelController::class, 'attachMedicineStore'])->name('attachMedicineStore');

        Route::put('labels/{label}', [LabelController::class, 'update'])->name('update');

        Route::delete('labels/{label}', [LabelController::class, 'destroy'])->name('destroy');
        Route::delete('labels/{label}/medicines/{medicine}/detach', [LabelController::class, 'detachMedicine'])->name('detachMedicine');
    });

    /**
     * Routes for waybills.
     *
     * @return route
     */
    Route::name('waybills.')->group(function () {
        Route::get('waybills', [WaybillController::class, 'index'])->name('index');
        Route::get('waybills/create', [WaybillController::class, 'create'])->name('create');
        Route::get('waybills/edit/{waybill}', [WaybillController::class, 'edit'])->name('edit');
        Route::get('waybills/{waybill}', [WaybillController::class, 'show'])->name('show');

        Route::post('waybills', [WaybillController::class, 'store'])->name('store');

        Route::put('waybills/{waybill}', [WaybillController::class, 'update'])->name('update');

        Route::delete('waybills/{waybill}', [WaybillController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for agency projects.
     *
     * @return route
     */
    Route::name('agencyProjects.')->group(function () {
        Route::get('agency-projects', [AgencyProjectController::class, 'index'])->name('index');
        Route::get('agency-projects/create', [AgencyProjectController::class, 'create'])->name('create');
        Route::get('agency-projects/filterAgencies', [AgencyProjectController::class, 'filterAgencies'])->name('filterAgencies');
        Route::get('agency-projects/addPurchaseOrder', [MedicineController::class, 'addPurchaseOrder'])->name('addPurchaseOrder');
        Route::get('agency-projects/edit/{agencyProject}', [AgencyProjectController::class, 'edit'])->name('edit');
        Route::get('agency-projects/{agencyProject}', [AgencyProjectController::class, 'show'])->name('show');
        Route::get('agency-projects/{agencyProject}/purchase-order/attach', [AgencyProjectController::class, 'attachPurchaseOrderForm'])->name('attachPurchaseOrderForm');

        Route::post('agency-projects', [AgencyProjectController::class, 'store'])->name('store');
        Route::post('agency-projects/{agencyProject}/purchase-order', [AgencyProjectController::class, 'attachPurchaseOrderStore'])->name('attachPurchaseOrderStore');

        Route::put('agency-projects/{agencyProject}', [AgencyProjectController::class, 'update'])->name('update');

        Route::delete('agency-projects/{agencyProject}', [AgencyProjectController::class, 'destroy'])->name('destroy');
        Route::delete('agency-projects/{agencyProject}/purchase-order/{purchaserOrder}/detach', [AgencyProjectController::class, 'detachPurchaseOrder'])->name('detachPurchaseOrder');
    });

    /**
     * Routes for packages
     *
     * @return route
     */
    Route::name('packages.')->group(function () {
        Route::get('packages', [PackageController::class, 'index'])->name('index');
        Route::get('packages/create', [PackageController::class, 'create'])->name('create');
        Route::get('packages/edit/{package}', [PackageController::class, 'edit'])->name('edit');
        Route::get('packages/{package}', [PackageController::class, 'show'])->name('show');

        Route::post('packages', [PackageController::class, 'store'])->name('store');

        Route::put('packages/{package}', [PackageController::class, 'update'])->name('update');

        Route::delete('packages/{package}', [PackageController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for point of sale
     *
     * @return route
     */
    Route::name('pos.')->group(function () {
        Route::get('pos', [CartController::class, 'index'])->name('index');
        Route::post('pos/search-reference', [CartController::class, 'searchReference'])->name('searchReference');
    });

    Route::name('cart.')->group(function () {
        Route::get('cart/{cart}/checkout', [CartController::class, 'checkout'])->name('checkout');
        Route::post('cart/{cart}/charge', [CartController::class, 'charge'])->name('charge');
        Route::get('cart/{cart}/details', [CartController::class, 'details'])->name('details');
        Route::get('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustment'])->name('adjustment');
        Route::post('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustItem'])->name('adjustment');

        // Ajax
        Route::post('/cart/basket', [CartController::class, 'updateBasket'])->name('cart.basket');
        Route::delete('/cart/cartItem/{cartItem}', [CartController::class, 'removeItem'])->name('basket');
        Route::post('/cart/{cart}/discount', [CartController::class, 'addDiscount'])->name('discount');
        Route::post('/cart/{cart}/customer/{customer}', [CartController::class, 'addCustomer'])->name('customer');
        Route::post('/cart/{cart}/medicine/{medicine}', [CartController::class, 'addToCart'])->name('addToCart');
    });

    /**
     * Routes for expenses
     *
     * @return route
     */
    Route::name('expenses.')->group(function () {
        Route::get('expenses', [ExpenseController::class, 'index'])->name('index');
        Route::get('expenses/create', [ExpenseController::class, 'create'])->name('create');
        Route::get('expenses/edit/{expense}', [ExpenseController::class, 'edit'])->name('edit');
        Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->name('show');

        Route::post('expenses', [ExpenseController::class, 'store'])->name('store');

        Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->name('update');

        Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });


    /**
     * Routes for stock adjustments.
     *
     * @return route
     */
    Route::name('stockAdjustments.')->group(function () {
        Route::get('stock-adjustments/create', [StockAdjustmentController::class, 'create'])->name('create');
        Route::get('stock-adjustments/transaction/{transaction}', [StockAdjustmentController::class, 'index'])->name('index');

        Route::post('stock-adjustments', [StockAdjustmentController::class, 'store'])->name('store');
    });

    /**
     * Routes for users
     *
     * @return route
     */
    Route::name('users.')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('index');
        Route::get('users/create', [UserController::class, 'create'])->name('create');
        Route::get('users/edit/{user}', [UserController::class, 'edit'])->name('edit');
        Route::get('users/{user}', [UserController::class, 'show'])->name('show');
        Route::get('users/{user}/role/attach', [UserController::class, 'attachRoleForm'])->name('attachRoleForm');

        Route::post('users', [UserController::class, 'store'])->name('store');
        Route::post('users/{user}/role', [UserController::class, 'attachRoleStore'])->name('attachRoleStore');

        Route::put('users/{user}', [UserController::class, 'update'])->name('update');

        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::delete('users/{user}/roles/{role}/detach', [UserController::class, 'detachRole'])->name('detachRole');
    });

    /**
     * Routes for reports
     *
     * @return route
     */
    Route::name('reports.')->group(function () {
        Route::get('reports/receipts', [ReportController::class, 'receipt'])->name('receipts');
        Route::get('reports/sales-summary', [ReportController::class, 'salesSummary'])->name('salesSummary');
        Route::get('reports/sales-by-label', [ReportController::class, 'salesByLabel'])->name('salesByLabel');
        Route::get('reports/sales-by-label/{label}/sales-by-label-details', [ReportController::class, 'salesByLabelDetails'])->name('salesByLabelDetails');
        Route::get('reports/sales-by-item', [ReportController::class, 'salesByItem'])->name('salesByItem');
        Route::get('reports/cart/{cart}/receipt-detail', [ReportController::class, 'receiptDetail'])->name('receiptDetail');
        Route::get('reports/sales-by-employee', [ReportController::class, 'salesByEmployee'])->name('salesByEmployee');
        Route::get('reports/receivables/payment-type/{paymentType}', [ReportController::class, 'receivables'])->name('receivables');
        Route::get('reports/receivables/{cart}/receivable-detail', [ReportController::class, 'receivableDetail'])->name('receivableDetail');
        Route::get('reports/receivables/{cart}/collect', [ReportController::class, 'collectReceivableForm'])->name('collectReceivableForm');
        Route::get('reports/discounts', [ReportController::class, 'discount'])->name('discounts');
        Route::get('reports/taxes', [ReportController::class, 'taxes'])->name('taxes');
        Route::get('reports/expenses', [ReportController::class, 'expenses'])->name('expenses');

        Route::post('reports/receivables/{cart}/collect', [ReportController::class, 'collectReceivableStore'])->name('collectReceivableStore');

    });

    /**
     * Routes for roles
     *
     * @return route
     */
    Route::name('roles.')->group(function () {
        Route::get('roles/{role}', function () {
            //
        })->name('show');
    });

    Route::get('{route}/{id}/documents', [MediaController::class, 'show'])->name('medias.show');
    Route::get('{route}/{id}/document/attach', [MediaController::class, 'attachDocumentForm'])->name('medias.attachDocumentForm');
    Route::post('{route}/{id}/document', [MediaController::class, 'attachDocumentStore'])->name('medias.attachDocumentStore');

    Route::get('{route}/{id}/documents/{document}/detach', [MediaController::class, 'detachDocument'])->name('medias.detachDocument');
});
