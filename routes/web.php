<?php

use App\Http\Controllers\AccountTitleController;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\CompanyDetail;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Label;
use App\Models\Lot;
use App\Models\Manufacturer;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Shelve;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Waybill;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CompanyDetailController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\EndingInventoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GeneralInventoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LotController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\PricingItemController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderItemController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\PurchaseRequestItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ShelveController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierItemController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\TruckingController;
use App\Http\Controllers\WaybillController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpiredInventoryController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\TruckingItemController;
use App\Http\Controllers\InventoryAdjustmentController;
use App\Http\Controllers\ReceiptEntryController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingItemController;
use App\Http\Controllers\InventoryCountDiscrepancyController;
use App\Http\Controllers\BatchDeliveryController;
use App\Http\Controllers\CustomerCategoryController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\SupplierDiscountController;
use App\Http\Controllers\SupplierItemDiscountController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\AdjustmentRequestController;
use App\Http\Controllers\AdjustmentRequestItemController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AppDiscountController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ClaimTypeController;
use App\Http\Controllers\BadOrderController;
use App\Http\Controllers\BadOrderItemController;
use App\Http\Controllers\SummaryReportController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\CollectionTransactionController;
use App\Http\Controllers\DateTimeRecordController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\EmployeeBenefitController;
use App\Http\Controllers\EmployeeBenefitTypeController;
use App\Http\Controllers\PayableController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ExpenseDistributionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeJobController;
use App\Http\Controllers\EmployeeRateController;
use App\Http\Controllers\ItemIngredientController;
use App\Http\Controllers\PayableTransactionController;
use App\Http\Controllers\InventoryWithdrawalController;
use App\Http\Controllers\InventoryWithdrawalItemController;
use App\Http\Controllers\PurchasePlanningController;
use App\Http\Controllers\FloatingInventoryController;
use App\Http\Controllers\ItemVariantController;
use App\Http\Controllers\ModifierController;
use App\Http\Controllers\ModifierItemController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\PettyCashController;
use App\Http\Controllers\PettyCashDisbursementController;
use App\Http\Controllers\SupplierReportController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VariantController;
use App\Models\BatchDelivery;
use App\Models\Booking;
use App\Models\ChartOfAccount;
use App\Models\CollectionTransaction;
use App\Models\Debt;
use App\Models\Delivery;
use App\Models\EmployeeRate;
use App\Models\ExpiredInventory;
use App\Models\GeneralInventory;
use App\Models\InventoryAdjustment;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Pricing;
use App\Models\ReceiptEntry;
use App\Models\Size;
use App\Models\Trucking;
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

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return redirect()->route('dashboard');
})->name('dashboard');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('cart-items', [DashboardController::class, 'cartItems'])->name('dashboard.cartItems');
    Route::get('cart-items/{cartItem}/update-item-cost', [DashboardController::class, 'cartItemCost'])->name('dashboard.cartItemCost');

    Route::put('cart-items/{cartItem}', [DashboardController::class, 'cartItemCostStore'])->name('dashboard.cartItemCostStore');

    /**
     * Routes for Brand model.
     */
    Route::name('brands.')->group(function () {
        Route::get('brands', [BrandController::class, 'index'])->middleware('can:viewAny,' . Brand::class)->name('index');
        Route::get('brands/create', [BrandController::class, 'create'])->middleware('can:create,' . Brand::class)->name('create');
        Route::get('brands/edit/{brand}', [BrandController::class, 'edit'])->middleware('can:update,brand')->name('edit');
        Route::get('brands/{brand}', [BrandController::class, 'show'])->middleware('can:view,brand')->name('show');

        Route::post('brands', [BrandController::class, 'store'])->middleware('can:create,' . Brand::class)->name('store');

        Route::put('brands/{brand}', [BrandController::class, 'update'])->middleware('can:update,brand')->name('update');

        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->middleware('can:forceDelete,brand')->name('destroy');
    });

    /**
     * Routes for Category model.
     */
    Route::name('categories.')->group(function () {
        Route::get('categories', [CategoryController::class, 'index'])->middleware('can:viewAny,' . Category::class)->name('index');
        Route::get('categories/create', [CategoryController::class, 'create'])->middleware('can:create,' . Category::class)->name('create');
        Route::get('categories/edit/{category}', [CategoryController::class, 'edit'])->middleware('can:update,category')->name('edit');
        Route::get('categories/{category}', [CategoryController::class, 'show'])->middleware('can:view,category')->name('show');

        Route::post('categories', [CategoryController::class, 'store'])->middleware('can:create,' . Category::class)->name('store');

        Route::put('categories/{category}', [CategoryController::class, 'update'])->middleware('can:update,category')->name('update');

        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('can:forceDelete,category')->name('destroy');
    });

    /**
     * Routes for company details
     */
    Route::name('companyDetails.')->group(function () {
        Route::get('company-details', [CompanyDetailController::class, 'index'])->middleware('can:viewAny,' . CompanyDetail::class)->name('index');
        Route::get('company-details/type/{type}/create', [CompanyDetailController::class, 'create'])->middleware('can:create,' . CompanyDetail::class)->name('create');
        Route::get('company-details/{companyDetail}/type/{type}/edit', [CompanyDetailController::class, 'edit'])->middleware('can:update,companyDetail')->name('edit');

        Route::post('company-details/type/{type}', [CompanyDetailController::class, 'store'])->middleware('can:create,' . CompanyDetail::class)->name('store');

        Route::put('company-details/{companyDetail}/type/{type}', [CompanyDetailController::class, 'update'])->middleware('can:update,companyDetail')->name('update');

        Route::delete('company-details/{companyDetail}', [CompanyDetailController::class, 'destroy'])->middleware('can:forceDelete,companyDetail')->name('destroy');
    });

    Route::get('purchase-order-details', [CompanyDetailController::class, 'purchaseOrderDetails'])->middleware('can:viewAny,' . CompanyDetail::class)->name('companyPurchaseOrderDetails.purchaseOrderDetails');

    Route::get('receipt-details', [CompanyDetailController::class, 'receiptDetails'])->middleware('can:viewAny,' . CompanyDetail::class)->name('companyReceiptDetails.receiptDetails');

    /**
     * Routes for Item model.
     */
    Route::name('items.')->group(function () {
        Route::get('items', [ItemController::class, 'index'])->middleware('can:viewAny,' . Item::class)->name('index');
        Route::get('items/create', [ItemController::class, 'create'])->middleware('can:create,' . Item::class)->name('create');
        Route::get('items/export', [ItemController::class, 'export'])->middleware('can:viewAny,' . Item::class)->name('export');
        Route::get('items/related/{relatedModel?}/{parentId?}', [ItemController::class, 'getRelated'])->middleware('can:create,' . Item::class)->name('related');
        Route::get('items/import', [ItemController::class, 'importForm'])->middleware('can:viewAny,' . Item::class)->name('importForm');
        Route::get('items/import-beginning-inventory', [ItemController::class, 'importBeginningInventoryForm'])->middleware('can:create,' . Item::class)->name('importBeginningInventoryForm');
        Route::get('items/edit/{item}', [ItemController::class, 'edit'])->middleware('can:update,item')->name('edit');
        Route::get('items/{item}', [ItemController::class, 'show'])->middleware('can:view,item')->name('show');
        Route::get('items/{item}/attach-promo-items/{promoItemId?}', [ItemController::class, 'attachPromoItemForm'])->name('attachPromoItemForm');
        Route::get('items/{item}/promo-items', [ItemController::class, 'promoItems'])->middleware('can:view,item')->name('promoItems');
        Route::get('items/{item}/label/attach', [ItemController::class, 'attachLabelForm'])->middleware('can:update,item')->name('attachLabelForm');
        Route::get('items/{item}/manufacturer/attach', [ItemController::class, 'attachManufacturerForm'])->middleware('can:update,item')->name('attachManufacturerForm');
        Route::get('items/{item}/sizes/attach', [ItemController::class, 'attachSizeForm'])->middleware('can:update,item')->name('attachSizeForm');
        Route::get('items/{item}/modifiers/attach', [ItemController::class, 'attachModifierForm'])->middleware('can:update,item')->name('attachModifierForm');
        Route::get('items/{item}/item-suppliers/create', [ItemController::class, 'itemSupplierCreate'])->name('itemSupplierCreate');

        Route::post('items', [ItemController::class, 'store'])->middleware('can:create,' . Item::class)->name('store');
        Route::post('items/import', [ItemController::class, 'import'])->middleware('can:create,' . Item::class)->name('import');
        Route::post('items/import-beginning-inventory', [ItemController::class, 'importBeginningInventory'])->middleware('can:create,' . Item::class)->name('importBeginningInventory');

        Route::post('items/{item}/label', [ItemController::class, 'attachLabelStore'])->middleware('can:update,item')->name('attachLabelStore');
        Route::post('items/{item}/manufacturer', [ItemController::class, 'attachManufacturerStore'])->middleware('can:update,item')->name('attachManufacturerStore');
        Route::post('items/{item}/size', [ItemController::class, 'attachSizeStore'])->middleware('can:update,item')->name('attachSizeStore');
        Route::post('items/{item}/modifier', [ItemController::class, 'attachModifierStore'])->middleware('can:update,item')->name('attachModifierStore');

        Route::put('items/{item}', [ItemController::class, 'update'])->middleware('can:update,item')->name('update');
        Route::put('items/{item}/attach-promo-items', [ItemController::class, 'attachPromoItemStore'])->middleware('can:update,item')->name('attachPromoItemStore');

        Route::delete('items/{item}', [ItemController::class, 'destroy'])->middleware('can:forceDelete,item')->name('destroy');
        Route::delete('items/{item}/label/{label}/detach', [ItemController::class, 'detachLabel'])->middleware('can:update,item')->name('detachLabel');
        Route::delete('items/{item}/manufacturer/{manufacturer}/detach', [ItemController::class, 'detachManufacturer'])->middleware('can:update,item')->name('detachManufacturer');
        Route::delete('items/{item}/size/{size}/detach', [ItemController::class, 'detachSize'])->middleware('can:update,item')->name('detachSize');
        Route::delete('items/{item}/modifier/{modifier}/detach', [ItemController::class, 'detachModifier'])->middleware('can:update,item')->name('detachModifier');
        Route::delete('items/{item}/item-supplier/{supplierItem}', [ItemController::class, 'deleteItemSupplier'])->name('deleteItemSupplier');
        Route::delete('items/{item}/promo-items/{promoItem}/detach', [ItemController::class, 'detachPromoItem'])
            ->middleware('can:update,item')->name('detachPromoItem');
    });

    /**
     * Routes of manufacturers.
     */
    Route::name('manufacturers.')->group(function () {
        Route::get('manufacturers', [ManufacturerController::class, 'index'])->middleware('can:viewAny,' . Manufacturer::class)->name('index');
        Route::get('manufacturers/create', [ManufacturerController::class, 'create'])->middleware('can:create,' . Manufacturer::class)->name('create');
        Route::get('manufacturers/edit/{manufacturer}', [ManufacturerController::class, 'edit'])->middleware('can:update,manufacturer')->name('edit');
        Route::get('manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])->middleware('can:view,manufacturer')->name('show');
        Route::get('manufacturers/{manufacturer}/item/attach', [ManufacturerController::class, 'attachItemForm'])->middleware('can:update,manufacturer')->name('attachItemForm');

        Route::post('manufacturers', [ManufacturerController::class, 'store'])->middleware('can:create,' . Manufacturer::class)->name('store');
        Route::post('manufacturers/{manufacturer}/item', [ManufacturerController::class, 'attachItemStore'])->middleware('can:update,manufacturer')->name('attachItemStore');

        Route::put('manufacturers/{manufacturer}', [ManufacturerController::class, 'update'])->middleware('can:view,manufacturer')->name('update');

        Route::delete('manufacturers/{manufacturer}', [ManufacturerController::class, 'destroy'])->middleware('can:forceDelete,manufacturer')->name('destroy');
        Route::delete('manufacturers/{manufacturer}/item/{item}/detach', [ManufacturerController::class, 'detachItem'])->middleware('can:update,manufacturer')->name('detachItem');
    });

    /**
     * Routes for sections.
     */
    Route::name('sections.')->group(function () {
        Route::get('sections', [SectionController::class, 'index'])->name('index');
        Route::get('sections/create', [SectionController::class, 'create'])->name('create');
        Route::get('sections/edit/{section}', [SectionController::class, 'edit'])->name('edit');
        Route::get('sections/{section}', [SectionController::class, 'show'])->name('show');

        Route::post('sections', [SectionController::class, 'store'])->name('store');

        Route::put('sections/{section}', [SectionController::class, 'update'])->name('update');

        Route::delete('sections/{section}', [SectionController::class, 'destroy'])->name('destroy');
    });

    Route::name('endingInventories.')->group(function () {
        Route::get('ending-inventories', [EndingInventoryController::class, 'index'])->name('index');
        Route::get('ending-inventories/create', [EndingInventoryController::class, 'create'])->name('create');
        Route::get('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'show'])->name('show');
        Route::get('ending-inventories/edit/{endingInventory}', [EndingInventoryController::class, 'edit'])->name('edit');

        Route::post('ending-inventories', [EndingInventoryController::class, 'store'])->name('store');

        Route::post('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'update'])->name('update');

        Route::delete('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'destroy'])->name('destroy');
    });

    Route::name('generalInventories.')->group(function () {
        Route::get('general-inventories', [GeneralInventoryController::class, 'index'])->middleware('can:viewAny,' . GeneralInventory::class)->name('index');
    });

    /**
     * Routes for inventories.
     */
    Route::name('inventories.')->group(function () {
        Route::get('inventories', [InventoryController::class, 'index'])->middleware('can:viewAny,' . Inventory::class)->name('index');
        Route::get('inventories/valuation', [InventoryController::class, 'valuation'])->middleware('can:viewValuation,' . Inventory::class)->name('valuation');
        Route::get('inventories/valuation/{item}', [InventoryController::class, 'valuationDetails'])->middleware('can:viewAny,' . Inventory::class)->name('valuationDetails');
        Route::get('inventories/create', [InventoryController::class, 'create'])->middleware('can:create,' . Inventory::class)->name('create');
        Route::get('inventories/export', [InventoryController::class, 'export'])->middleware('can:viewAny,' . Inventory::class)->name('export');
        Route::get('inventories/import', [InventoryController::class, 'importForm'])->middleware('can:viewAny,' . Inventory::class)->name('importForm');
        Route::get('inventories/item/{item}', [InventoryController::class, 'item'])->middleware('can:viewAny,' . Inventory::class)->name('item');
        Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->middleware('can:view,inventory')->name('show');
        Route::get('inventories/{inventory}/edit', [InventoryController::class, 'edit'])->middleware('can:update,inventory')->name('edit');
        Route::get('inventories/{inventory}/lot/attach', [InventoryController::class, 'attachLotForm'])->middleware('can:update,inventory')->name('attachLotForm');
        Route::get('inventories/{inventory}/shelve/attach', [InventoryController::class, 'attachShelveForm'])->middleware('can:update,inventory')->name('attachShelveForm');
        Route::get('inventories/{inventory}/waybill/attach', [InventoryController::class, 'attachWaybillForm'])->middleware('can:update,inventory')->name('attachWaybillForm');
        Route::get('inventories/{inventory}/warehouses/attach', [InventoryController::class, 'attachWarehouseForm'])->name('attachWarehouseForm');
        Route::get('inventories/{inventory}/warehouses/detach', [InventoryController::class, 'detachWarehouse'])->name('detachWarehouse');

        Route::post('inventories', [InventoryController::class, 'store'])->middleware('can:create,' . Inventory::class)->name('store');
        Route::post('inventories/import', [InventoryController::class, 'import'])->middleware('can:create,' . Inventory::class)->name('import');
        Route::post('inventories/{inventory}/lot', [InventoryController::class, 'attachLotStore'])->middleware('can:update,inventory')->name('attachLotStore');
        Route::post('inventories/{inventory}/shelve', [InventoryController::class, 'attachShelveStore'])->middleware('can:update,inventory')->name('attachShelveStore');
        Route::post('inventories/{inventory}/waybill', [InventoryController::class, 'attachWaybillStore'])->middleware('can:update,inventory')->name('attachWaybillStore');

        Route::put('inventories/{inventory}', [InventoryController::class, 'update'])->middleware('can:update,inventory')->name('update');
        Route::put('inventories/{inventory}/warehouses/detach', [InventoryController::class, 'attachWarehouseStore'])->middleware('can:update,inventory')->name('attachWarehouseStore');

        Route::delete('inventories/{inventory}/lot/{lot}/detach', [InventoryController::class, 'detachLot'])->middleware('can:update,inventory')->name('detachLot');
        Route::delete('inventories/{inventory}/shelve/{shelve}/detach', [InventoryController::class, 'detachShelve'])->middleware('can:update,inventory')->name('detachShelve');
        Route::delete('inventories/{inventory}/waybill/{waybill}/detach', [InventoryController::class, 'detachWaybill'])->middleware('can:update,inventory')->name('detachWaybill');
    });

    Route::name('truckings.')->group(function () {
        Route::get('truckings', [TruckingController::class, 'index'])->middleware('can:viewAny,' . Trucking::class)->name('index');
        Route::get('truckings/create', [TruckingController::class, 'create'])->middleware('can:create,' . Trucking::class)->name('create');
        Route::get('truckings/edit/{trucking}', [TruckingController::class, 'edit'])->middleware('can:update,trucking')->name('edit');
        Route::get('truckings/{trucking}', [TruckingController::class, 'show'])->middleware('can:view,trucking')->name('show');
        Route::get('truckings/{trucking}/trucking-items/ending-inventory', [TruckingController::class, 'endingInventory'])->name('endingInventory');
        Route::get('truckings/{trucking}/batch-delivery/attach', [TruckingController::class, 'attachBatchDeliveryForm'])->name('attachBatchDeliveryForm');
        Route::get('truckings/{trucking}/carts/{cart}', [TruckingController::class, 'cart'])->name('cart');
        Route::get('truckings/{trucking}/trucking-report', [TruckingController::class, 'truckingReport'])->name('truckingReport');
        Route::get('truckings/{trucking}/trucking-items/ending-inventory/ending-inventory-report', [TruckingController::class, 'endingInventoryReport'])->name('endingInventoryReport');
        Route::get('truckings/{trucking}/employee/attach', [TruckingController::class, 'attachEmployeeForm'])->name('attachEmployeeForm');
        Route::get('truckings/{trucking}/trucking-items/export', [TruckingController::class, 'export'])->name('export');

        Route::post('truckings', [TruckingController::class, 'store'])->name('store');
        Route::post('truckings/{trucking}/batch-delivery', [TruckingController::class, 'attachBatchDeliveryStore'])->name('attachBatchDeliveryStore');
        Route::post('truckings/{trucking}/employee', [TruckingController::class, 'attachEmployeeStore'])->name('attachEmployeeStore');

        Route::put('truckings/{trucking}', [TruckingController::class, 'update'])->name('update');

        Route::delete('truckings/{trucking}', [TruckingController::class, 'destroy'])->middleware('can:forceDelete,trucking')->name('destroy');
        Route::delete('truckings/{trucking}/batch-delivery/{batchDelivery}/detach', [TruckingController::class, 'detachBatchDelivery'])->name('detachBatchDelivery');
    });


    /**
     * Routes or collections.
     *
     * @return route
     */
    Route::name('collections.')->group(function () {
        Route::get('collections', [CollectionController::class, 'index'])->middleware('can:viewAny,' . Customer::class)->name('index');
        Route::get('collections/statement-of-accounts', [CollectionController::class, 'statementOfAccounts'])->name('statementOfAccounts');
        Route::get('collections/customers/{customer}/transactions', [CollectionController::class, 'transactions'])->middleware('can:viewAny,' . Customer::class)->name('transactions');
        Route::get('collections/{collection}/collection-transactions/{collectionTransaction}/histories', [CollectionController::class, 'histories'])->middleware('can:viewAny,' . Customer::class)->name('histories');
        Route::get('collections/{collection}/collection-transactions/{collectionTransaction}/payments', [CollectionTransactionController::class, 'payments'])->name('payments');
        Route::get('collections/{collection}/type/{type}/export', [CollectionTransactionController::class, 'export'])->name('export');
        Route::get('collections/sales-person/{salesPerson}/export-statement-of-account', [CollectionController::class, 'exportStatementOfAccount'])->name('exportStatementOfAccount');
        Route::get('collections/customers/{customer}/transactions/cancel/{collectionTransaction}', [CollectionTransactionController::class, 'cancel'])->name('cancel');
    });

    /**
     * Routes for shelves.
     *
     * @return route
     */
    Route::name('shelves.')->group(function () {
        Route::get('shelves', [ShelveController::class, 'index'])->middleware('can:viewAny,' . Shelve::class)->name('index');
        Route::get('shelves/create', [ShelveController::class, 'create'])->middleware('can:create,' . Shelve::class)->name('create');
        Route::get('shelves/edit/{shelve}', [ShelveController::class, 'edit'])->middleware('can:update,shelve')->name('edit');
        Route::get('shelves/{shelve}', [ShelveController::class, 'show'])->middleware('can:view,shelve')->name('show');
        Route::get('shelves/{shelve}/inventory/attach', [ShelveController::class, 'attachInventoryForm'])->middleware('can:update,shelve')->name('attachInventoryForm');

        Route::post('shelves', [ShelveController::class, 'store'])->middleware('can:create,' . Shelve::class)->name('store');
        Route::post('shelves/{shelve}/inventory', [ShelveController::class, 'attachInventoryStore'])->middleware('can:update,shelve')->name('attachInventoryStore');

        Route::put('shelves/{shelve}', [ShelveController::class, 'update'])->middleware('can:update,shelve')->name('update');

        Route::delete('shelves/{shelve}', [ShelveController::class, 'destroy'])->middleware('can:forceDelete,shelve')->name('destroy');
        Route::delete('shelves/{shelve}/inventory/{inventory}/detach', [ShelveController::class, 'detachInventory'])->middleware('can:update,shelve')->name('detachInventory');
    });

    /**
     * Routes for customers.
     *
     * @return route
     */
    Route::name('customers.')->group(function () {
        Route::get('customers', [CustomerController::class, 'index'])->middleware('can:viewAny,' . Customer::class)->name('index');
        Route::get('customers/create', [CustomerController::class, 'create'])->middleware('can:create,' . Customer::class)->name('create');
        Route::get('customers/export', [CustomerController::class, 'export'])->middleware('can:viewAny,' . Customer::class)->name('export');
        Route::get('customers/importForm', [CustomerController::class, 'importForm'])->middleware('can:create,' . Customer::class)->name('importForm');
        Route::get('customers/getAttributes', [CustomerController::class, 'getAttributes'])->name('getAttributes');
        Route::get('customers/edit/{customer}', [CustomerController::class, 'edit'])->middleware('can:update,customer')->name('edit');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->middleware('can:view,customer')->name('show');
        Route::get('customers/{customer}/purchase-order/attach', [CustomerController::class, 'attachPurchaseOrderForm'])->middleware('can:update,customer')->name('attachPurchaseOrderForm');
        Route::get('customers/{customer}/pricings/attach', [CustomerController::class, 'attachPricingForm'])->name('attachPricingForm');

        Route::post('customers', [CustomerController::class, 'store'])->middleware('can:create,' . Customer::class)->name('store');
        Route::post('customers/{customer}/purchase-order', [CustomerController::class, 'attachPurchaseOrderStore'])->middleware('can:update,customer')->name('attachPurchaseOrderStore');
        Route::post('customers/{customer}/pricings', [CustomerController::class, 'attachPricingStore'])->middleware('can:update,customer')->name('attachPricingStore');
        Route::post('customers/import', [CustomerController::class, 'import'])->middleware('can:create,' . Customer::class)->name('import');

        Route::put('customers/{customer}', [CustomerController::class, 'update'])->middleware('can:update,customer')->name('update');

        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])
            ->middleware('can:forceDelete,customer')->name('destroy');
        Route::delete('customers/{customer}/pricings/{pricing}/detach-pricing', [CustomerController::class, 'detachPricing'])
            ->name('detachPricing');
    });

    /**
     * Routes for Customer Category model.
     */
    Route::name('customerCategories.')->group(function () {
        Route::get('customer-categories', [CustomerCategoryController::class, 'index'])->name('index');
        Route::get('customer-categories/create', [CustomerCategoryController::class, 'create'])->name('create');
        Route::get('customer-categories/edit/{customerCategory}', [CustomerCategoryController::class, 'edit'])->name('edit');
        Route::get('customer-categories/{customerCategory}', [CustomerCategoryController::class, 'show'])->name('show');

        Route::post('customer-categories', [CustomerCategoryController::class, 'store'])->name('store');

        Route::put('customer-categories/{customerCategory}', [CustomerCategoryController::class, 'update'])->name('update');

        Route::delete('customer-categories/{customerCategory}', [CustomerCategoryController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for municipalitites.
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

    Route::name('barangays.')->group(function () {
        Route::get('barangays', [BarangayController::class, 'index'])->name('index');
        Route::get('barangays/create', [BarangayController::class, 'create'])->name('create');
        Route::get('barangays/edit/{barangay}', [BarangayController::class, 'edit'])->name('edit');
        Route::get('barangays/{barangay}', [BarangayController::class, 'show'])->name('show');

        Route::post('barangays', [BarangayController::class, 'store'])->name('store');

        Route::put('barangays/{barangay}', [BarangayController::class, 'update'])->name('update');

        Route::delete('barangays/{barangay}', [BarangayController::class, 'destroy'])->name('destroy');
    });

    Route::name('sizes.')->group(function () {
        Route::get('sizes', [SizeController::class, 'index'])->middleware('can:viewAny,' . Size::class)->name('index');
        Route::get('sizes/create', [SizeController::class, 'create'])->name('create');
        Route::get('sizes/edit/{size}', [SizeController::class, 'edit'])->name('edit');
        Route::get('sizes/{size}/attach-item', [SizeController::class, 'attachItemForm'])->name('attachItemForm');
        Route::get('sizes/{size}', [SizeController::class, 'show'])->name('show');

        Route::post('sizes', [SizeController::class, 'store'])->name('store');
        Route::post('sizes/{size}/attach-item', [SizeController::class, 'attachItemStore'])->name('attachItemStore');

        Route::put('sizes/{size}', [SizeController::class, 'update'])->name('update');

        Route::delete('sizes/{size}', [SizeController::class, 'destroy'])->middleware('can:forceDelete,size')->name('destroy');
        Route::delete('sizes/{size}/items/{item}', [SizeController::class, 'detachItem'])->name('detachItem');
    });

    Route::name('pricings.')->group(function () {
        Route::get('pricings', [PricingController::class, 'index'])->middleware('can:viewAny,' . Pricing::class)->name('index');
        Route::get('pricings/create', [PricingController::class, 'create'])->name('create');
        Route::get('pricings/{pricing}/edit', [PricingController::class, 'edit'])->name('edit');
        Route::get('pricings/{pricing}', [PricingController::class, 'show'])->name('show');

        Route::post('pricings', [PricingController::class, 'store'])->name('store');

        Route::put('pricings/{pricing}', [PricingController::class, 'update'])->name('update');

        Route::delete('pricings/{pricing}', [PricingController::class, 'destroy'])->middleware('can:forceDelete,pricing')->name('destroy');
    });

    Route::name('pricingItems.')->group(function () {
        Route::get('pricings/{pricing}/pricing-item/create', [PricingItemController::class, 'create'])->name('create');
        Route::get('pricings/{pricing}/items', [PricingItemController::class, 'items'])->name('items');
        Route::get('pricings/{pricing}/pricing-item/{pricingItem}/edit', [PricingItemController::class, 'edit'])->name('edit');
        Route::get('pricings/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'show'])->name('show');

        Route::post('pricings/{pricing}/pricing-item', [PricingItemController::class, 'store'])->name('store');

        Route::put('pricings/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'update'])->name('update');

        Route::delete('pricing/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for suppliers.
     *
     * @return route
     */
    Route::name('suppliers.')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index'])->middleware('can:viewAny,' . Supplier::class)->name('index');
        Route::get('suppliers/create', [SupplierController::class, 'create'])->middleware('can:create,' . Supplier::class)->name('create');
        Route::get('suppliers/export', [SupplierController::class, 'export'])->middleware('can:viewAny,' . Supplier::class)->name('export');
        Route::get('suppliers/importForm', [SupplierController::class, 'importForm'])->middleware('can:create,' . Supplier::class)->name('importForm');
        Route::get('suppliers/edit/{supplier}', [SupplierController::class, 'edit'])->middleware('can:update,supplier')->name('edit');
        Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('can:view,supplier')->name('show');
        Route::get('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderForm'])->middleware('can:update,supplier')->name('attachPurchaseOrderForm');

        Route::post('suppliers', [SupplierController::class, 'store'])->middleware('can:create,' . Supplier::class)->name('store');
        Route::post('suppliers/import', [SupplierController::class, 'import'])->middleware('can:create,' . Supplier::class)->name('import');
        Route::post('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderStore'])->middleware('can:update,supplier')->name('attachPurchaseOrderStore');

        Route::get('suppliers/{supplier}/users/attach', [SupplierController::class, 'attachUserForm'])->name('attachUserForm');
        Route::get('suppliers/{supplier}/users/detach', [SupplierController::class, 'detachUser'])->name('detachUser');
        Route::put('suppliers/{supplier}/users', [SupplierController::class, 'attachUserStore'])->name('attachUserStore');

        Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->middleware('can:update,supplier')->name('update');

        Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->middleware('can:forceDelete,supplier')->name('destroy');
        Route::delete('suppliers/{supplier}/purchase-order/{purchaseOrder}/detach', [SupplierController::class, 'detachPurchaseOrder'])->middleware('can:update,supplier')->name('detachPurchaseOrder');
    });

    /**
     * Routes for lots.
     *
     * @return route
     */
    Route::name('lots.')->group(function () {
        Route::get('lots', [LotController::class, 'index'])->middleware('can:viewAny,' . Lot::class)->name('index');
        Route::get('lots/expirations', [LotController::class, 'expiration'])->middleware('can:viewAny,' . Lot::class)->name('expiration');
        Route::get('lots/create', [LotController::class, 'create'])->middleware('can:create,' . Lot::class)->name('create');
        Route::get('lots/edit/{lot}', [LotController::class, 'edit'])->middleware('can:update,lot')->name('edit');
        Route::get('lots/{lot}', [LotController::class, 'show'])->middleware('can:view,lot')->name('show');

        Route::post('lots', [LotController::class, 'store'])->middleware('can:create,' . Lot::class)->name('store');

        Route::put('lots/{lot}', [LotController::class, 'update'])->middleware('can:update,lot')->name('update');

        Route::delete('lots/{lot}', [LotController::class, 'destroy'])->middleware('can:forceDelete,lot')->name('destroy');
    });

    /**
     * Routes for supplier items.
     *
     * @return route
     */
    Route::name('supplierItems.')->group(function () {
        Route::get('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'index'])->name('index');
        Route::get('suppliers/{supplier}/supplier-items/create', [SupplierItemController::class, 'create'])->name('create');
        Route::get('suppliers/{supplier}/supplier-items/edit/{supplierItem}', [SupplierItemController::class, 'edit'])->name('edit');
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'show'])->name('show');

        Route::post('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'store'])->name('store');

        Route::put('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'update'])->name('update');

        Route::delete('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for supplier items.
     *
     * @return route
     */
    Route::name('supplierItemDiscounts.')->group(function () {
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts', [SupplierItemDiscountController::class, 'index'])->name('index');
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts/create', [SupplierItemDiscountController::class, 'create'])->name('create');
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts/edit/{supplierItemDiscount}', [SupplierItemDiscountController::class, 'edit'])->name('edit');
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts/{supplierItemDiscount}', [SupplierItemDiscountController::class, 'show'])->name('show');

        Route::post('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts', [SupplierItemDiscountController::class, 'store'])->name('store');

        Route::put('suppliers/{supplier}/supplier-items/{supplierItem}/supplier-item-discounts/{supplierItemDiscount}', [SupplierItemDiscountController::class, 'update'])->name('update');

        Route::delete('suppliers/{supplier}/supplier-items/{supplierItem}//supplier-item-discounts/{supplierItemDiscount}', [SupplierItemDiscountController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchase requests.
     *
     * @return route
     */
    Route::name('purchaseRequests.')->group(function () {
        Route::get('purchase-requests', [PurchaseRequestController::class, 'index'])->middleware('can:viewAny,' . PurchaseRequest::class)->name('index');
        Route::get('purchase-requests/create', [PurchaseRequestController::class, 'create'])->middleware('can:create,' . PurchaseRequest::class)->name('create');
        Route::get('purchase-requests/edit/{purchaseRequest}', [PurchaseRequestController::class, 'edit'])->middleware('can:update,purchaseRequest')->name('edit');
        Route::get('purchase-requests/{purchaseRequest}/comment', [PurchaseRequestController::class, 'comment'])->middleware('can:update,purchaseRequest')->name('comment');
        Route::get('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'show'])->middleware('can:view,purchaseRequest')->name('show');

        Route::post('purchase-requests', [PurchaseRequestController::class, 'store'])->middleware('can:create,' . PurchaseRequest::class)->name('store');
        Route::post('purchase-requests/{dateRange?}/generate', [PurchaseRequestController::class, 'createFromRange'])->middleware('can:create,' . PurchaseRequest::class)->name('createFromRange');
        Route::post('purchase-requests/approve/{purchaseRequest}', [PurchaseRequestController::class, 'approve'])->middleware('can:approve,purchaseRequest')->name('approve');
        Route::post('purchase-requests/reject/{purchaseRequest}', [PurchaseRequestController::class, 'reject'])->middleware('can:reject,purchaseRequest')->name('reject');

        Route::post('purchase-requests/review/{purchaseRequest}', [PurchaseRequestController::class, 'review'])->middleware('can:review,purchaseRequest')->name('review');

        Route::put('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'update'])->middleware('can:update,purchaseRequest')->name('update');

        Route::delete('purchase-requests/{purchaseRequest}', [PurchaseRequestController::class, 'destroy'])->middleware('can:forceDelete,purchaseRequest')->name('destroy');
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
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('index');
        Route::get('purchase-orders/dues', [PurchaseOrderController::class, 'dues'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('dues');
        Route::get('purchase-orders/paid', [PurchaseOrderController::class, 'paid'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('paid');
        Route::get('purchase-orders/pending', [PurchaseOrderController::class, 'pending'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('pending');
        Route::get('purchase-orders/delivery', [PurchaseOrderController::class, 'delivery'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('delivery');
        Route::get('purchase-orders/edit/{purchaseOrder}', [PurchaseOrderController::class, 'edit'])->middleware('can:update,purchaseOrder')->name('edit');
        Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->middleware('can:view,purchaseOrder')->name('show');
        Route::get('purchase-orders/{purchaseOrder}/refresh-discounts', [PurchaseOrderController::class, 'refreshDiscounts'])->name('refreshDiscounts');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-report', [PurchaseOrderController::class, 'purchaseOrderReport'])->name('purchaseOrderReport');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-print', [PurchaseOrderController::class, 'purchaseOrderPrint'])->name('purchaseOrderPrint');

        Route::get('purchase-orders/{purchaseOrder}/set/due-date', [PurchaseOrderController::class, 'setDueDate'])->name('setDueDate');
        Route::get('purchase-orders/cancel/{purchaseOrder}', [PurchaseOrderController::class, 'cancel'])->name('cancel');
        Route::get('purchase-orders/{purchaseOrder}/add/description', [PurchaseOrderController::class, 'addDescription'])->name('addDescription');

        Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->middleware('can:update,' . PurchaseOrder::class)->name('store');
        Route::post('purchase-orders/in-progress/{purchaseOrder}', [PurchaseOrderController::class, 'inProgress'])->middleware('can:setToInProgress,purchaseOrder')->name('inProgress');
        Route::post('purchase-orders/{purchaseOrder}/apply-sales-discount', [PurchaseOrderController::class, 'applySalesDiscount'])->name('applySalesDiscount');

        Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->middleware('can:update,purchaseOrder')->name('update');
        Route::put('purchase-orders/{purchaseOrder}/set', [PurchaseOrderController::class, 'storeDueDate'])->name('storeDueDate');
        Route::put('purchase-orders/{purchaseOrder}/description', [PurchaseOrderController::class, 'storeDescription'])->name('storeDescription');

        Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->middleware('can:forceDelete,purchaseOrder')->name('destroy');
    });

    /**
     * Routes for purchase order items.
     *
     * @return route
     */
    Route::name('purchaseOrderItems.')->group(function () {
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/create', [PurchaseOrderItemController::class, 'create'])->name('create');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'show'])->name('show');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'comment'])->name('comment');

        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'store'])->name('store');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/addToInventory', [PurchaseOrderItemController::class, 'addToInventory'])->name('addToInventory');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'commentStore'])->name('commentStore');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/completed', [PurchaseOrderItemController::class, 'completed'])->name('completed');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/pending', [PurchaseOrderItemController::class, 'pending'])->name('pending');
    });

    /**
     * Routes for labels.
     *
     * @return route
     */
    Route::name('labels.')->group(function () {
        Route::get('labels', [LabelController::class, 'index'])->middleware('can:viewAny,' . Label::class)->name('index');
        Route::get('labels/create', [LabelController::class, 'create'])->middleware('can:create,' . Label::class)->name('create');
        Route::get('labels/edit/{label}', [LabelController::class, 'edit'])->middleware('can:update,label')->name('edit');
        Route::get('labels/{label}', [LabelController::class, 'show'])->middleware('can:view,label')->name('show');
        Route::get('labels/{label}/item/attach', [LabelController::class, 'attachItemForm'])->middleware('can:update,label')->name('attachItemForm');

        Route::post('labels', [LabelController::class, 'store'])->middleware('can:create,' . Label::class)->name('store');
        Route::post('labels/{label}/item', [LabelController::class, 'attachItemStore'])->middleware('can:update,label')->name('attachItemStore');

        Route::put('labels/{label}', [LabelController::class, 'update'])->middleware('can:update,label')->name('update');

        Route::delete('labels/{label}', [LabelController::class, 'destroy'])->middleware('can:forceDelete,label')->name('destroy');
        Route::delete('labels/{label}/items/{item}/detach', [LabelController::class, 'detachItem'])->middleware('can:update,label')->name('detachItem');
    });

    /**
     * Routes for waybills.
     *
     * @return route
     */
    Route::name('waybills.')->group(function () {
        Route::get('waybills', [WaybillController::class, 'index'])->middleware('can:viewAny,' . Waybill::class)->name('index');
        Route::get('waybills/create', [WaybillController::class, 'create'])->middleware('can:create,' . Waybill::class)->name('create');
        Route::get('waybills/edit/{waybill}', [WaybillController::class, 'edit'])->middleware('can:update,waybill')->name('edit');
        Route::get('waybills/{waybill}', [WaybillController::class, 'show'])->middleware('can:view,waybill')->name('show');

        Route::post('waybills', [WaybillController::class, 'store'])->middleware('can:create,' . Waybill::class)->name('store');

        Route::put('waybills/{waybill}', [WaybillController::class, 'update'])->middleware('can:update,waybill')->name('update');

        Route::delete('waybills/{waybill}', [WaybillController::class, 'destroy'])->middleware('can:forceDelete,waybill')->name('destroy');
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
        Route::get('pos', [CartController::class, 'index'])->middleware('can:viewAny,' . Cart::class)->name('index');
    });

    Route::name('cart.')->group(function () {
        Route::get('cart/{cart}/checkout', [CartController::class, 'checkout'])->name('checkout');
        Route::post('cart/{cart}/charge', [CartController::class, 'charge'])->name('charge');
        Route::get('cart/{cart}/details', [CartController::class, 'details'])->name('details');
        Route::get('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustment'])->name('adjustment');
        Route::get('cart/{cart}/salesInvoiceNumber/add', [CartController::class, 'addSalesInvoice'])->name('addSalesInvoice');
        Route::get('cart/{cart}/driver/add', [CartController::class, 'addDriver'])->name('addDriver');
        Route::get('cart/{cart}/collection-transactions/{collectionTransaction}/set-due-date', [CartController::class, 'setDueDate'])->name('setDueDate');
        Route::put('cart/{cart}/collection-transactions/{collectionTransaction}/set-due-date', [CartController::class, 'storeDueDate'])->name('storeDueDate');
        Route::post('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustmentCartItem'])->name('adjustmentCartItem');
        Route::get('cart/{cart}/deliveryReceiptNumber/add', [CartController::class, 'addDeliveryReceiptNumber'])->name('addDeliveryReceiptNumber');
        Route::get('cart/{cart}/salesman/attach', [CartController::class, 'attachSalesman'])->name('attachSalesman');
        Route::get('cart/{cart}/receipt-date/set', [CartController::class, 'setReceiptDate'])->name('setReceiptDate');
        Route::get('cart/{cart}/purchaseOrderNumber/add', [CartController::class, 'addPurchaseOrderNumber'])->name('addPurchaseOrderNumber');
        Route::get('cart/{cart}/remarks/add', [CartController::class, 'addRemarks'])->name('addRemarks');
        Route::get('cart/{cart}/generate-receipt', [CartController::class, 'generateCartReceipt'])
            ->name('generateReceipt');

        Route::get('cart/{cart}/salesman/detach', [CartController::class, 'detachSalesman'])->name('detachSalesman');

        Route::put('cart/{cart}/salesInvoiceNumber', [CartController::class, 'storeSalesInvoice'])->name('storeSalesInvoice');
        Route::put('cart/{cart}/driver', [CartController::class, 'storeDriver'])->name('storeDriver');
        Route::put('cart/{cart}/deliveryReceiptNumber', [CartController::class, 'storeDeliveryReceiptNumber'])->name('storeDeliveryReceiptNumber');
        Route::put('cart/{cart}/salesman', [CartController::class, 'storeSalesman'])->name('storeSalesman');
        Route::put('cart/{cart}/receipt-date/set', [CartController::class, 'storeReceiptDate'])->name('storeReceiptDate');
        Route::put('cart/{cart}/purchaseOrderNumber', [CartController::class, 'storePurchaseOrderNumber'])->name('storePurchaseOrderNumber');
        Route::put('cart/{cart}/remarks', [CartController::class, 'storeRemarks'])->name('storeRemarks');
        Route::delete('cart/{cart}', [CartController::class, 'removeDraftCart'])->name('removeDraftCart');

        // Ajax
        Route::post('/cart/basket', [CartController::class, 'updateBasket'])->name('cart.basket');
        Route::post('/cart/{cart}/discount', [CartController::class, 'addDiscount'])->name('discount');
        Route::post('/cart/{cart}/deliveryCharge', [CartController::class, 'deliveryCharge'])->name('deliveryCharge');
        Route::post('/cart/{cart}/customer', [CartController::class, 'addCustomer'])->name('customer');
        Route::post('/cart/{cart}/item/{item}', [CartController::class, 'addToCart'])->name('addToCart');
        Route::post('/cart/{cart}/item/{item}/size/{size}', [CartController::class, 'addToCartBySize'])->name('addToCartBySize');
        Route::post('/cart/{cart}/cartItem/{cartItem}/add-item-discount', [CartController::class, 'addItemDiscount'])->name('addItemDiscount');
        Route::post('cart/{cart}/cartItem/{cartItem}/size/{size}/detach', [CartController::class, 'detachSize'])->name('detachSize');

        Route::delete('/cart/cartItem/{cartItem}', [CartController::class, 'removeItem'])->name('basket');
    });

    /**
     * Routes for expenses
     *
     * @return route
     */
    Route::name('expenses.')->group(function () {
        Route::get('purchases/expenses', [ExpenseController::class, 'index'])->middleware('can:viewAny,' . Expense::class)->name('index');
        Route::get('expenses/create/{payable?}', [ExpenseController::class, 'create'])->middleware('can:create,' . Expense::class)->name('create');
        Route::get('expenses/edit/{expense}', [ExpenseController::class, 'edit'])->middleware('can:update,expense')->name('edit');
        Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->middleware('can:view,expense')->name('show');
        Route::get('expenses/{expense}/mark-as-paid', [ExpenseController::class, 'markAsPaid'])->middleware('can:view,expense')->name('markAsPaid');

        Route::get('expenses/details/{expenseCategory}/{date?}', [ExpenseController::class, 'details'])->middleware('can:viewAny,' . Expense::class)->name('details');

        Route::post('expenses', [ExpenseController::class, 'store'])->middleware('can:create,' . Expense::class)->name('store');
        Route::get('expenses/{expense}/submit', [ExpenseController::class, 'submit'])->name('submit');

        Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->middleware('can:view,expense')->name('update');
    });


    /**
     * Routes for stock adjustments.
     *
     * @return route
     */
    Route::name('stockAdjustments.')->group(function () {
        Route::get('stock-adjustments/create', [StockAdjustmentController::class, 'create'])->middleware('can:create,' . StockAdjustment::class)->name('create');
        Route::get('stock-adjustments/transaction/{transaction}', [StockAdjustmentController::class, 'index'])->middleware('can:viewAny,' . StockAdjustment::class)->name('index');

        Route::post('stock-adjustments', [StockAdjustmentController::class, 'store'])->middleware('can:create,' . StockAdjustment::class)->name('store');
    });

    /**
     * Routes for users
     *
     * @return route
     */
    Route::name('users.')->group(function () {
        Route::get('users', [UserController::class, 'index'])->middleware('can:viewAny,' . User::class)->name('index');
        Route::get('users/create', [UserController::class, 'create'])->middleware('can:create,' . User::class)->name('create');
        Route::get('users/edit/{user}', [UserController::class, 'edit'])->middleware('can:edit,user')->name('edit');
        Route::get('users/{user}', [UserController::class, 'show'])->middleware('can:view,user')->name('show');
        Route::get('users/{user}/role/attach', [UserController::class, 'attachRoleForm'])->middleware('can:attachRole,user')->name('attachRoleForm');
        Route::get('users/{user}/notification/attach', [UserController::class, 'attachReceiveNotificationForm'])->name('attachReceiveNotificationForm');

        Route::post('users', [UserController::class, 'store'])->middleware('can:create,' . User::class)->name('store');
        Route::post('users/{user}/role', [UserController::class, 'attachRoleStore'])->middleware('can:attachRole,user')->name('attachRoleStore');
        Route::post('users/{user}/notification', [UserController::class, 'attachReceiveNotificationStore'])->name('attachReceiveNotificationStore');

        Route::put('users/{user}', [UserController::class, 'update'])->middleware('can:update,user')->name('update');

        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('can:delete,user')->name('destroy');
        Route::delete('users/{user}/roles/{role}/detach', [UserController::class, 'detachRole'])->name('detachRole');
        Route::delete('users/{user}/notifications/{receiveNotification}', [UserController::class, 'detachReceiveNotification'])->name('detachReceiveNotification');
    });

    /**
     * Routes for reports
     *
     * @return route
     */
    Route::name('reports.')->group(function () {
        Route::get('reports/summary-report', [SummaryReportController::class, 'summaryReport'])->name('summaryReport');
        Route::get('reports/sales-summary', [ReportController::class, 'salesSummary'])->middleware('can:viewReports,' . Cart::class)->name('salesSummary');
        Route::get('reports/sales-by-label', [ReportController::class, 'salesByLabel'])->middleware('can:viewReports,' . Cart::class)->name('salesByLabel');
        Route::get('reports/sales-by-label/{label}/sales-by-label-details', [ReportController::class, 'salesByLabelDetails'])->middleware('can:viewReports,' . Cart::class)->name('salesByLabelDetails');
        Route::get('reports/sales-by-item', [ReportController::class, 'salesByItem'])->middleware('can:viewReports,' . Cart::class)->name('salesByItem');
        Route::get('reports/cart/{cart}/receipt-detail', [ReportController::class, 'receiptDetail'])->middleware('can:viewReport,cart')->name('receiptDetail');
        Route::get('reports/new-receipt-detail', [ReportController::class, 'newReceiptDetail'])->name('newReceiptDetail');
        Route::get('reports/sales-by-employee', [ReportController::class, 'salesByEmployee'])->middleware('can:viewReports,' . Cart::class)->name('salesByEmployee');
        Route::get('reports/sales-by-customer-category', [ReportController::class, 'salesByCustomerCategory'])->middleware('can:viewReports,' . Cart::class)->name('salesByCustomerCategory');
        Route::get('reports/sales-by-principal', [ReportController::class, 'salesByPrincipal'])->middleware('can:viewReports,' . Cart::class)->name('salesByPrincipal');
        Route::get('reports/receivables/payment-type/{paymentType}', [ReportController::class, 'receivables'])->middleware('can:viewReports,' . Cart::class)->name('receivables');
        Route::get('reports/receivables/{cart}/receivable-detail', [ReportController::class, 'receivableDetail'])->middleware('can:viewReports,' . Cart::class)->name('receivableDetail');
        Route::get('reports/receivables/{cart}/collect', [ReportController::class, 'collectReceivableForm'])->middleware('can:viewReports,' . Cart::class)->name('collectReceivableForm');
        Route::get('reports/discounts', [ReportController::class, 'discount'])->middleware('can:viewReports,' . Cart::class)->name('discounts');
        Route::get('reports/taxes', [ReportController::class, 'taxes'])->middleware('can:viewReports,' . Cart::class)->name('taxes');
        Route::get('reports/expenses', [ReportController::class, 'expenses'])->middleware('can:viewExpense,' . Cart::class)->name('expenses');
        Route::get('reports/refunds', [ReportController::class, 'refunds'])->middleware('can:viewReports,' . Cart::class)->name('refunds');
        Route::get('reports/bad-orders', [ReportController::class, 'badOrders'])->middleware('can:viewReports,' . Cart::class)->name('badOrders');
        Route::get('reports/bad-orders/{badOrder}', [ReportController::class, 'badOrderShow'])->middleware('can:viewReports,' . Cart::class)->name('badOrderShow');
        Route::get('reports/refunds/{refund}', [ReportController::class, 'refundShow'])->middleware('can:viewReports,' . Cart::class)->name('refundShow');
        Route::get('reports/sales-by-salesperson', [ReportController::class, 'salesBySalesperson'])->middleware('can:viewReports,' . Cart::class)->name('salesBySalesperson');
        Route::get('reports/trucking-sales', [ReportController::class, 'truckingSales'])->name('truckingSales');
        Route::get('reports/trucking-sales/{trucking}', [ReportController::class, 'truckingSalesDetails'])->name('truckingSalesDetails');
        Route::get('reports/sales-by-salesperson/{user}', [ReportController::class, 'salesBySalespersonDetails'])->name('salesBySalespersonDetails');
        Route::get('reports/sales-by-item/{item}/salesByItemDetails', [ReportController::class, 'salesByItemDetails'])->middleware('can:viewReports,' . Cart::class)->name('salesByItemDetails');
        Route::post('reports/receivables/{cart}/collect', [ReportController::class, 'collectReceivableStore'])->middleware('can:viewReports,' . Cart::class)->name('collectReceivableStore');
        Route::get('reports/receipts/export', [ReportController::class, 'export'])->middleware('can:export,' . Cart::class)->name('export');
        Route::get('reports/expenses/export', [ReportController::class, 'exportExpenses'])->middleware('can:export,' . Cart::class)->name('exportExpenses');
        Route::get('reports/sales-by-item/export', [ReportController::class, 'exportSalesByItem'])->middleware('can:export,' . Cart::class)->name('exportSalesByItem');
        Route::get('reports/sales-by-principal/export', [ReportController::class, 'exportSalesByPrincipal'])->middleware('can:export,' . Cart::class)->name('exportSalesByPrincipal');
        Route::get('reports/sales-by-customer-category/export', [ReportController::class, 'exportSalesByCustomerCategory'])->middleware('can:export,' . Cart::class)->name('exportSalesByCustomerCategory');
        Route::get('reports/discounts/export', [ReportController::class, 'exportDiscounts'])->middleware('can:export,' . Cart::class)->name('exportDiscounts');
        Route::get('reports/taxes/export', [ReportController::class, 'exportTaxes'])->middleware('can:export,' . Cart::class)->name('exportTaxes');
        Route::get('reports/salesperson/export', [ReportController::class, 'exportSalesBySalesperson'])->middleware('can:export,' . Cart::class)->name('exportSalesBySalesperson');
        Route::get('reports/invoice/{cart}/export', [ReportController::class, 'exportInvoice'])->middleware('can:export,' . Cart::class)->name('exportInvoice');
        Route::get('reports/customers-report', [ReportController::class, 'customersReport'])->name('customersReport');
        Route::get('reports/customers-report/export', [ReportController::class, 'exportCustomersReport'])->name('exportCustomersReport');
        Route::get('reports/sales-per-item/export', [ReportController::class, 'exportSalesPerItem'])->middleware('can:export,' . Cart::class)->name('exportSalesPerItem');
    });

    /**
     * Routes for warehouses.
     *
     * @return route
     */
    Route::name('warehouses.')->group(function () {
        Route::get('warehouses', [WarehouseController::class, 'index'])->middleware('can:viewAny,' . Brand::class)->name('index');
        Route::get('warehouses/create', [WarehouseController::class, 'create'])->middleware('can:create,' . Brand::class)->name('create');
        Route::get('warehouses/edit/{warehouse}', [WarehouseController::class, 'edit'])->middleware('can:update,warehouse')->name('edit');
        Route::get('warehouses/{warehouse}', [WarehouseController::class, 'show'])->middleware('can:view,warehouse')->name('show');

        Route::post('warehouses', [WarehouseController::class, 'store'])->middleware('can:create,' . Brand::class)->name('store');

        Route::put('warehouses/{warehouse}', [WarehouseController::class, 'update'])->middleware('can:update,warehouse')->name('update');

        Route::delete('warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->middleware('can:forceDelete,warehouse')->name('destroy');
    });

    Route::name('debts.')->group(function () {
        Route::get('debts', [DebtController::class, 'index'])->middleware('can:viewAny,' . Debt::class)->name('index');
        Route::get('debts/create', [DebtController::class, 'create'])->middleware('can:create,' . Debt::class)->name('create');
        Route::get('debts/edit/{debt}', [DebtController::class, 'edit'])->name('edit');
        Route::get('debts/{debt}', [DebtController::class, 'show'])->name('show');

        Route::post('debts', [DebtController::class, 'store'])->name('store');

        Route::put('debts/{debt}', [DebtController::class, 'update'])->name('update');

        Route::delete('debts/{debt}', [DebtController::class, 'destroy'])->name('destroy');
    });

    Route::name('payments.')->group(function () {
        Route::get('payments/collections/{collection}/collection-transactions/{collectionTransaction}/create', [PaymentController::class, 'create'])->name('create');
        Route::get('collections/customers/{customer}/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('receipt');
        Route::get('payments/customers/{customer}/transaction', [PaymentController::class, 'transaction'])->name('transaction');
        Route::post('collections/{collection}/collection-transactions/{collectionTransaction}/payment', [PaymentController::class, 'store'])->name('store');
    });

    Route::name('expiredInventories.')->group(function () {
        Route::get('expired-inventories', [ExpiredInventoryController::class, 'index'])->middleware('can:viewAny,' . ExpiredInventory::class)->name('index');
        Route::get('expired-inventories/item/{item}', [ExpiredInventoryController::class, 'item'])->name('item');
        Route::get('expired-inventories/{expiredInventory}', [ExpiredInventoryController::class, 'show'])->name('show');
    });
    Route::name('chartOfAccounts.')->group(function () {
        Route::get('chart-of-accounts', [ChartOfAccountController::class, 'index'])->middleware('can:viewAny,' . ChartOfAccount::class)->name('index');
        Route::get('chart-of-accounts/tree-view', [ChartOfAccountController::class, 'treeView'])->name('treeView');
        Route::get('chart-of-accounts/create', [ChartOfAccountController::class, 'create'])->middleware('can:create,' . ChartOfAccount::class)->name('create');
        Route::get('chart-of-accounts/edit/{chartOfAccount}', [ChartOfAccountController::class, 'edit'])->name('edit');
        Route::get('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'show'])->name('show');
        Route::get('chart-of-accounts/{chartOfAccount}/account-title/create', [ChartOfAccountController::class, 'accountTitleCreate'])->name('accountTitleCreate');
        Route::get('chart-of-accounts/{chartOfAccount}/account-title/edit/{accountTitle}', [ChartOfAccountController::class, 'accountTitleEdit'])->name('accountTitleEdit');

        Route::post('chart-of-accounts', [ChartOfAccountController::class, 'store'])->name('store');
        Route::post('chart-of-accounts/{chartOfAccount}/account-title', [ChartOfAccountController::class, 'accountTitleStore'])->name('accountTitleStore');

        Route::put('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'update'])->name('update');
        Route::put('chart-of-accounts/{chartOfAccount}/account-title/{accountTitle}', [ChartOfAccountController::class, 'accountTitleUpdate'])->name('accountTitleUpdate');

        Route::delete('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'destroy'])->name('destroy');
        Route::delete('chart-of-accounts/{chartOfAccount}/account-title/{accountTitle}', [ChartOfAccountController::class, 'deleteAccountTitle'])->name('deleteAccountTitle');
    });

    Route::name('truckingItems.')->group(function () {
        Route::get('truckings/{trucking}/trucking-items/create', [TruckingItemController::class, 'create'])->name('create');
        Route::get('truckings/{trucking}/trucking-items/edit/{truckingItem}', [TruckingItemController::class, 'edit'])->name('edit');

        Route::post('truckings/{trucking}/trucking-items', [TruckingItemController::class, 'store'])->name('store');

        Route::put('truckings/{trucking}/trucking-items/{truckingItem}', [TruckingItemController::class, 'update'])->name('update');

        Route::delete('truckings/{trucking}/trucking-items/{truckingItem}', [TruckingItemController::class, 'destroy'])->name('destroy');
    });

    Route::name('inventoryAdjustments.')->group(function () {
        Route::get('inventory-adjustments', [InventoryAdjustmentController::class, 'index'])->middleware('can:viewAny,' . InventoryAdjustment::class)->name('index');
        Route::get('inventory-adjustments/create', [InventoryAdjustmentController::class, 'create'])->name('create');
        Route::get('inventory-adjustments/{inventoryAdjustment}', [InventoryAdjustmentController::class, 'show'])->name('show');

        Route::post('inventory-adjustments', [InventoryAdjustmentController::class, 'store'])->name('store');
    });

    Route::name('receiptEntries.')->group(function () {
        Route::get('receipt-entries', [ReceiptEntryController::class, 'index'])->middleware('can:viewAny,' . ReceiptEntry::class)->name('index');
        Route::get('receipt-entries/{purchaseOrder}/complete-purchase-order', [ReceiptEntryController::class, 'completePurchaseOrder'])->name('completePurchaseOrder');

        Route::get('receipt-entries/suppliers/{supplier}/purchase-orders', [ReceiptEntryController::class, 'supplierPurchaseOrder'])->name('supplierPurchaseOrder');
        Route::get('receipt-entries/purchase-orders/{purchaseOrder}/receipt-entry', [ReceiptEntryController::class, 'receiptEntry'])->name('receiptEntry');
        Route::get('receipt-entries/{receiptEntry}/inventory/create', [ReceiptEntryController::class, 'inventory'])->name('inventory');
        Route::get('receipt-entries/purchase-orders/{purchaseOrder}/receipt-entry/add/item', [ReceiptEntryController::class, 'receiptEntryAddItem'])->name('receiptEntryAddItem');

        Route::get('receipt-entries/{receiptEntry}/save-to-inventory', [ReceiptEntryController::class, 'receiptEntryInventoryStore'])->name('receiptEntryInventoryStore');
        Route::post('receipt-entries/receipt-entry-inventory', [ReceiptEntryController::class, 'receiptEntryInventory'])->name('receiptEntryInventory');

        Route::delete('receipt-entries/receipt-entry-inventory/{receiptEntryInventory}', [ReceiptEntryController::class, 'deleteReceiptEntryInventory'])->name('deleteReceiptEntryInventory');
    });

    Route::name('supplierDiscounts.')->group(function () {
        Route::get('suppliers/{supplier}/supplier-discounts', [SupplierDiscountController::class, 'index'])->name('index');
        Route::get('suppliers/{supplier}/supplier-discounts/create', [SupplierDiscountController::class, 'create'])->name('create');
        Route::get('suppliers/{supplier}/supplier-discounts/edit/{supplierDiscount}', [SupplierDiscountController::class, 'edit'])->name('edit');
        Route::get('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'show'])->name('show');

        Route::post('suppliers/{supplier}/supplier-discounts', [SupplierDiscountController::class, 'store'])->name('store');

        Route::put('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'update'])->name('update');

        Route::delete('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'destroy'])->name('destroy');
    });

    Route::name('bookings.')->group(function () {
        Route::get('bookings', [BookingController::class, 'index'])->middleware('can:viewAny,' . Booking::class)->name('index');
        Route::get('bookings/create', [BookingController::class, 'create'])->name('create');
        Route::get('bookings/customers', [BookingController::class, 'customers'])->name('customers');
        Route::get('bookings/edit/{booking}', [BookingController::class, 'edit'])->name('edit');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('show');
        Route::get('bookings/{booking}/booking-comparison', [BookingController::class, 'booking'])->name('booking');
        Route::get('bookings/{booking}/booking-cart-comparison', [BookingController::class, 'bookingCartComparison'])->name('bookingCartComparison');
        Route::get('bookings/{booking}/booking-report', [BookingController::class, 'bookingReport'])->name('bookingReport');
        Route::get('bookings/{booking}/checkout', [BookingController::class, 'checkout'])->middleware('can:checkout,booking')->name('checkout');
        Route::get('bookings/{booking}/categories', [BookingController::class, 'categories'])->name('categories');
        Route::get('bookings/{booking}/items', [BookingController::class, 'items'])->name('items');
        Route::get('bookings/{booking}/suppliers', [BookingController::class, 'suppliers'])->name('suppliers');
        Route::get('bookings/{booking}/convert/quotation-to-booking', [BookingController::class, 'quotationToBooking'])->name('quotationToBooking');

        Route::post('bookings', [BookingController::class, 'store'])->name('store');

        Route::put('bookings/{booking}', [BookingController::class, 'update'])->name('update');

        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('destroy');
    });

    Route::name('bookingItems.')->group(function () {
        Route::get('bookings/{booking}/booking-items/create', [BookingItemController::class, 'create'])->name('create');
        Route::get('bookings/{booking}/booking-items/edit/{bookingItem}', [BookingItemController::class, 'edit'])->name('edit');

        Route::post('bookings/{booking}/booking-items', [BookingItemController::class, 'store'])->name('store');

        Route::put('bookings/{booking}/booking-items/{bookingItem}', [BookingItemController::class, 'update'])->name('update');

        Route::delete('bookings/{booking}/booking-items/{bookingItem}', [BookingItemController::class, 'destroy'])->name('destroy');
    });

    Route::name('inventoryCountDiscrepancies.')->group(function () {
        Route::get('inventory-count-discrepancies', [InventoryCountDiscrepancyController::class, 'index'])->middleware('can:viewAny,' . InventoryCountDiscrepancy::class)->name('index');
        Route::get('inventory-count-discrepancies/create', [InventoryCountDiscrepancyController::class, 'create'])->middleware('can:create,' . InventoryCountDiscrepancy::class)->name('create');
        Route::get('inventory-count-discrepancies/items', [InventoryCountDiscrepancyController::class, 'items'])->name('items');
        Route::get('inventory-count-discrepancies/{inventoryCountDiscrepancy}/update-purchase-price',
            [InventoryCountDiscrepancyController::class, 'inventoryPurchasePrice'])->name('inventoryPurchasePrice');

        Route::put('inventory-count-discrepancies/{inventoryCountDiscrepancy}',
            [InventoryCountDiscrepancyController::class, 'inventoryPurchasePriceStore'])->name('inventoryPurchasePriceStore');
    });

    Route::name('batchDeliveries.')->group(function () {
        Route::get('deliveries/batch-deliveries', [BatchDeliveryController::class, 'index'])->middleware('can:viewAny,' . BatchDelivery::class)->name('index');
        Route::get('deliveries/batch-deliveries/create', [BatchDeliveryController::class, 'create'])->middleware('can:create,' . BatchDelivery::class)->name('create');
        Route::get('deliveries/batch-deliveries/edit/{batchDelivery}', [BatchDeliveryController::class, 'edit'])->name('edit');
        Route::get('deliveries/batch-deliveries/{batchDelivery}', [BatchDeliveryController::class, 'show'])->name('show');

        Route::delete('deliveries/batch-deliveries/{batchDelivery}', [BatchDeliveryController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for deliveries
     *
     * @return route
     */
    Route::name('deliveries.')->group(function () {
        Route::get('deliveries', [DeliveryController::class, 'index'])->middleware('can:viewAny,' . Delivery::class)->name('index');
        Route::get('deliveries/create', [DeliveryController::class, 'create'])->middleware('can:create,' . Delivery::class)->name('create');
        Route::get('deliveries/attach-cart/{delivery}', [DeliveryController::class, 'attachCartForm'])->name('attachCartForm');
        Route::get('deliveries/edit/{delivery}', [DeliveryController::class, 'edit'])->name('edit');
        Route::get('deliveries/{delivery}', [DeliveryController::class, 'show'])->name('show');

        Route::post('deliveries', [DeliveryController::class, 'store'])->name('store');
        Route::post('deliveries/{delivery}/attachCart', [DeliveryController::class, 'attachCart'])->name('attachCart');

        Route::put('deliveries/{delivery}', [DeliveryController::class, 'update'])->name('update');

        Route::delete('deliveries/{delivery}', [DeliveryController::class, 'destroy'])->name('destroy');
        Route::delete('deliveries/{delivery}/carts/{cart}/detach-cart', [DeliveryController::class, 'detachCart'])->name('detachCart');
    });

    Route::get('tools/receipt-summary', [ToolController::class, 'receiptSummary'])->middleware('can:viewAny,' . Cart::class)->name('tools.receiptSummary');

    Route::name('adjustments.')->group(function () {
        Route::get('adjustments', [AdjustmentController::class, 'index'])->name('index');
        Route::get('customers/{customer}/carts/{cart}/adjustments/create', [AdjustmentController::class, 'create'])->name('create');
        Route::get('adjustments/{adjustment}', [AdjustmentController::class, 'show'])->name('show');

        Route::post('customers/{customer}/adjustments', [AdjustmentController::class, 'store'])->name('store');

        Route::delete('adjustments/{adjustment}', [AdjustmentController::class, 'destroy'])->name('destroy');
    });

    Route::name('adjustmentRequests.')->group(function () {
        Route::get('adjustments/{adjustment}/adjustment-requests/create', [AdjustmentRequestController::class, 'create'])->name('create');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/items', [AdjustmentRequestController::class, 'getItems'])->name('items');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/transaction-item-is-available', [AdjustmentRequestController::class, 'transactionItemIsAvailable'])->name('transactionItemIsAvailable');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/receipt', [AdjustmentRequestController::class, 'receipt'])->name('receipt');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'show'])->name('show');

        Route::post('adjustments/{adjustment}/adjustment-requests', [AdjustmentRequestController::class, 'store'])->name('store');

        Route::put('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'completeAdjustmentRequest'])->name('completeAdjustmentRequest');

        Route::delete('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'destroy'])->name('destroy');
    });

    Route::name('adjustmentRequestItems.')->group(function () {
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/create', [AdjustmentRequestItemController::class, 'create'])->name('create');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/{adjustmentRequestItem}', [AdjustmentRequestItemController::class, 'show'])->name('show');

        Route::delete('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/{adjustmentRequestItem}', [AdjustmentRequestItemController::class, 'destroy'])->name('destroy');
    });

    Route::name('deductions.')->group(function () {
        Route::get('deductions', [DeductionController::class, 'index'])->name('index');
        Route::get('deductions/create', [DeductionController::class, 'create'])->name('create');
        Route::get('deductions/customers/{customer}/edit/{deduction}', [DeductionController::class, 'edit'])->name('edit');
        Route::get('deductions/customers/{customer}/details', [DeductionController::class, 'show'])->name('show');

        Route::post('deductions', [DeductionController::class, 'store'])->name('store');

        Route::put('deductions/{deduction}/customers/{customer}', [DeductionController::class, 'update'])->name('update');

        Route::delete('deductions/{deduction}/customers/{customer}', [DeductionController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes or payables.
     *
     * @return route
     */
    Route::name('payables.')->group(function () {
        Route::get('payables', [PayableController::class, 'index'])->name('index');
        Route::get('payables/transactions/{payable}', [PayableController::class, 'transactions'])->name('transactions');
        Route::get('payables/create', [PayableController::class, 'create'])->name('create');
        Route::get('payables/{payable}/transactions/{payableTransaction}/histories', [PayableController::class, 'histories'])->name('histories');
        Route::get('payables/payableTransaction/export', [PayableController::class, 'exportPayableTransaction'])->name('exportPayableTransaction');
        Route::get('payables/export', [PayableController::class, 'exportPayable'])->name('exportPayable');
        Route::get('payables/partners', [PayableController::class, 'getPartners'])->name('partners');

        Route::get('payables/{payable}/transactions/{payableTransaction}/set-due-date', [PayableController::class, 'setDueDate'])->name('setDueDate');
        Route::put('payables/{payable}/transactions/{payableTransaction}/set-due-date', [PayableController::class, 'storeDueDate'])->name('storeDueDate');

        Route::get('payables/{payable}/transactions/{payableTransaction}/remarks', [PayableController::class, 'addRemarks'])->name('addRemarks');
        Route::put('payables/{payable}/transactions/{payableTransaction}/remarks', [PayableController::class, 'storeRemarks'])->name('storeRemarks');
    });

    /**
     * Route for payable transactions.
     */
    Route::name('payableTransactions.')->group(function() {
        Route::get('payable-transactions', [PayableTransactionController::class, 'index'])->name('index');
        Route::get('payables/{payable}/transactions/cancel/{payableTransaction}', [PayableTransactionController::class, 'cancel'])->name('cancel');
    });

    /**
     * Routes or disbursements.
     *
     * @return route
     */
    Route::name('disbursements.')->group(function () {
        ;
        Route::get('disbursements/create', [DisbursementController::class, 'create'])->name('create');
        Route::post('disbursements/', [DisbursementController::class, 'store'])->name('store');
    });

    /**
     * Routes or receipts.
     *
     * @return route
     */
    Route::name('receipts.')->group(function () {
        ;
        Route::get('receipts/index', [ReceiptController::class, 'index'])->name('index');
    });

    Route::name('expenseDistributions.')->group(function () {
        Route::get('expenses/{expense}/expense-distributions/create', [ExpenseDistributionController::class, 'create'])->name('create');
        Route::post('expenses/{expense}/expense-distributions', [ExpenseDistributionController::class, 'store'])->name('store');

        Route::delete('expenses/{expense}/expense-distributions/{expenseDistribution}', [ExpenseDistributionController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for employees
     *
     * @return route
     */
    Route::name('employees.')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->name('index');
        Route::get('employees/create', [EmployeeController::class, 'create'])->name('create');
        Route::get('employees/edit/{employee}', [EmployeeController::class, 'edit'])->name('edit');
        Route::get('employees/{employee}', [EmployeeController::class, 'show'])->name('show');
        Route::get('employees/{employee}/users/attach', [EmployeeController::class, 'attachUserForm'])->name('attachUserForm');
        Route::get('employees/{employee}/users/detach', [EmployeeController::class, 'detachUser'])->name('detachUser');

        Route::post('employees', [EmployeeController::class, 'store'])->name('store');

        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->name('update');
        Route::put('employees/{employee}/users', [EmployeeController::class, 'attachUserStore'])->name('attachUserStore');

        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('destroy');
    });


    /**
     * Routes for inventory withdrawals
     *
     * @return route
     */
    Route::name('inventoryWithdrawals.')->group(function () {
        Route::get('inventory-withdrawals', [InventoryWithdrawalController::class, 'index'])->name('index');
        Route::get('inventory-withdrawals/create', [InventoryWithdrawalController::class, 'create'])->name('create');
        Route::get('inventory-withdrawals/edit/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'edit'])->name('edit');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'show'])->name('show');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/submit', [InventoryWithdrawalController::class, 'submit'])->name('submit');

        Route::post('inventory-withdrawals', [InventoryWithdrawalController::class, 'store'])->name('store');

        Route::put('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'update'])->name('update');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'destroy'])->name('destroy');

        Route::get('inventory-withdrawals/{inventoryWithdrawal}/create-inventory', [InventoryWithdrawalController::class, 'createInventory'])->name('createInventory');
        Route::post('inventory-withdrawals/{inventoryWithdrawal}/save-to-inventory', [InventoryWithdrawalController::class, 'storeInventory'])->name('storeInventory');
    });

    /**
     * Routes for inventory withdrawal items
     *
     * @return route
     */
    Route::name('inventoryWithdrawalItems.')->group(function () {
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/create', [InventoryWithdrawalItemController::class, 'create'])->name('create');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/edit/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'edit'])->name('edit');

        Route::post('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items', [InventoryWithdrawalItemController::class, 'store'])->name('store');

        Route::put('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'update'])->name('update');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for item ingredients
     *
     * @return route
     */
    Route::name('itemIngredients.')->group(function () {
        Route::get('items-variants/{itemVariant}/ingredients/create', [ItemIngredientController::class, 'create'])->name('create');
        Route::get('items-variants/{itemVariant}/ingredients/edit/{itemIngredient}', [ItemIngredientController::class, 'edit'])->name('edit');

        Route::post('items-variants/{itemVariant}/ingredients', [ItemIngredientController::class, 'store'])->name('store');

        Route::put('items-variants/{itemVariant}/ingredients/{itemIngredient}', [ItemIngredientController::class, 'update'])->name('update');

        Route::delete('items-variants/{itemVariant}/ingredients/{itemIngredient}', [ItemIngredientController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for purchas planning
     *
     * @return route
     */
    Route::name('purchasePlannings.')->group(function () {
        Route::get('purchasePlannings', [PurchasePlanningController::class, 'index'])->name('index');
        Route::get('purchasePlannings/create', [PurchasePlanningController::class, 'create'])->name('create');
        Route::get('purchasePlannings/edit/{purchasePlanning}', [PurchasePlanningController::class, 'edit'])->name('edit');
        Route::get('purchasePlannings/{purchasePlanning}', [PurchasePlanningController::class, 'show'])->name('show');
        Route::get('purchasePlannings/{purchasePlanning}/purchase-request/attach', [PurchasePlanningController::class, 'attachPurchaseRequestForm'])->name('attachPurchaseRequestForm');

        Route::post('purchasePlannings', [PurchasePlanningController::class, 'store'])->name('store');
        Route::put('purchasePlannings/{purchasePlanning}', [PurchasePlanningController::class, 'update'])->name('update');
        Route::post('purchasePlannings/{purchasePlanning}/purchase-request', [PurchasePlanningController::class, 'attachPurchaseRequestStore'])->name('attachPurchaseRequestStore');
        Route::delete('purchasePlannings/{purchasePlanning}/purchase-request/{purchaseRequest}', [PurchasePlanningController::class, 'detachPurchaseRequest'])->name('detachPurchaseRequest');

        Route::delete('purchasePlannings/{purchasePlanning}', [PurchasePlanningController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for floating inventory
     *
     * @return route
     */
    Route::name('floatingInventories.')->group(function () {
        Route::get('floating-inventories', [FloatingInventoryController::class, 'index'])->name('index');
        Route::get('floating-inventories/{floatingInventory}/update-item-cost', [FloatingInventoryController::class, 'cartItemCost'])->name('cartItemCost');

        Route::put('floating-inventories/{floatingInventory}', [FloatingInventoryController::class, 'cartItemCostStore'])->name('cartItemCostStore');
    });

    /**
     * Routes for petty cash
     *
     * @return route
     */
    Route::name('pettyCashes.')->group(function () {
        Route::get('petty-cashes', [PettyCashController::class, 'index'])->name('index');
        Route::get('petty-cashes/create', [PettyCashController::class, 'create'])->name('create');
        Route::get('petty-cashes/edit/{pettyCash}', [PettyCashController::class, 'edit'])->name('edit');
        Route::get('petty-cashes/{pettyCash}', [PettyCashController::class, 'show'])->name('show');

        Route::post('petty-cashes', [PettyCashController::class, 'store'])->name('store');
        Route::get('petty-cashes/{pettyCash}/submit', [PettyCashController::class, 'submit'])->name('submit');

        Route::put('petty-cashes/{pettyCash}', [PettyCashController::class, 'update'])->name('update');

        Route::delete('petty-cashes/{pettyCash}', [PettyCashController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for petty cash disbursement
     *
     * @return route
     */
    Route::name('pettyCashDisbursements.')->group(function () {
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/create', [PettyCashDisbursementController::class, 'create'])->name('create');
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/edit/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'edit'])->name('edit');
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'show'])->name('show');

        Route::post('petty-cashes/{pettyCash}/petty-cash-disbursement', [PettyCashDisbursementController::class, 'store'])->name('store');

        Route::put('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'update'])->name('update');

        Route::delete('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for employee benefit type
     *
     * @return route
     */
    Route::name('employeeBenefitTypes.')->group(function () {
        Route::get('employee-benefit-types', [EmployeeBenefitTypeController::class, 'index'])->name('index');
        Route::get('employee-benefit-types/create', [EmployeeBenefitTypeController::class, 'create'])->name('create');
        Route::get('employee-benefit-types/edit/{employeeBenefitType}', [EmployeeBenefitTypeController::class, 'edit'])->name('edit');
        Route::get('employee-benefit-types/{employeeBenefitType}', [EmployeeBenefitTypeController::class, 'show'])->name('show');

        Route::post('employee-benefit-types', [EmployeeBenefitTypeController::class, 'store'])->name('store');

        Route::put('employee-benefit-types/{employeeBenefitType}', [EmployeeBenefitTypeController::class, 'update'])->name('update');

        Route::delete('employee-benefit-types/{employeeBenefitType}', [EmployeeBenefitTypeController::class, 'destroy'])->name('destroy');
    });

    /** Routes for employee Rates
     *
     * @return route
     */
    Route::name('employeeRates.')->group(function () {
        Route::get('employee-rates', [EmployeeRateController::class, 'index'])->name('index');
        Route::get('employee-rates/create', [EmployeeRateController::class, 'create'])->name('create');
        Route::get('employee-rates/edit/{employeeRate}', [EmployeeRateController::class, 'edit'])->name('edit');
        Route::get('employee-rates/{employeeRate}', [EmployeeRateController::class, 'show'])->name('show');

        Route::post('employee-rates', [EmployeeRateController::class, 'store'])->name('store');

        Route::put('employee-rates/{employeeRate}', [EmployeeRateController::class, 'update'])->name('update');

        Route::delete('employee-rates/{employeeRate}', [EmployeeRateController::class, 'destroy'])->name('destroy');
    });

     /**
     * Routes for department
     *
     * @return route
     */
    Route::name('departments.')->group(function () {
        Route::get('department', [DepartmentController::class, 'index'])->name('index');
        Route::get('department/create', [DepartmentController::class, 'create'])->name('create');
        Route::get('department/edit/{department}', [DepartmentController::class, 'edit'])->name('edit');
        Route::get('department/{department}', [DepartmentController::class, 'show'])->name('show');

        Route::post('department', [DepartmentController::class, 'store'])->name('store');

        Route::put('department/{department}', [DepartmentController::class, 'update'])->name('update');

        Route::delete('department/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for employee benefit
     *
     * @return route
     */
    Route::name('employeeBenefits.')->group(function () {
        Route::get('employee-benefit', [EmployeeBenefitController::class, 'index'])->name('index');
        Route::get('employee-benefit/create', [EmployeeBenefitController::class, 'create'])->name('create');
        Route::get('employee-benefit/edit/{employeeBenefit}', [EmployeeBenefitController::class, 'edit'])->name('edit');
        Route::get('employee-benefit/{employeeBenefit}', [EmployeeBenefitController::class, 'show'])->name('show');

        Route::post('employee-benefit', [EmployeeBenefitController::class, 'store'])->name('store');

        Route::put('employee-benefit/{employeeBenefit}', [EmployeeBenefitController::class, 'update'])->name('update');

        Route::delete('employee-benefit/{employeeBenefit}', [EmployeeBenefitController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for employee job
     *
     * @return route
     */
    Route::name('employeeJobs.')->group(function () {
        Route::get('employee-job', [EmployeeJobController::class, 'index'])->name('index');
        Route::get('employees/{employee}/employee-job/create', [EmployeeJobController::class, 'create'])->name('create');
        Route::get('employees/{employee}/employee-job/edit/{employeeJob}', [EmployeeJobController::class, 'edit'])->name('edit');
        Route::get('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'show'])->name('show');

        Route::post('employees/{employee}/employee-job', [EmployeeJobController::class, 'store'])->name('store');

        Route::put('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'update'])->name('update');

        Route::delete('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'destroy'])->name('destroy');
    });

     /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('claimTypes.')->group(function () {
        Route::get('claim-types', [ClaimTypeController::class, 'index'])->name('index');
        Route::get('claim-types/create', [ClaimTypeController::class, 'create'])->name('create');
        Route::get('claim-types/edit/{claimType}', [ClaimTypeController::class, 'edit'])->name('edit');
        Route::get('claim-types/{claimType}', [ClaimTypeController::class, 'show'])->name('show');

        Route::post('claim-types', [ClaimTypeController::class, 'store'])->name('store');

        Route::put('claim-types/{claimType}', [ClaimTypeController::class, 'update'])->name('update');

        Route::delete('claim-types/{claimType}', [ClaimTypeController::class, 'destroy'])->name('destroy');
    });

     /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('claims.')->group(function () {
        Route::get('claims', [ClaimController::class, 'index'])->name('index');
        Route::get('claims/create', [ClaimController::class, 'create'])->name('create');
        Route::get('claims/partners', [ClaimController::class, 'getPartners'])->name('getPartners');
        Route::get('claims/edit/{claim}', [ClaimController::class, 'edit'])->name('edit');
        Route::get('claims/{claim}', [ClaimController::class, 'show'])->name('show');
        Route::get('claims/{claim}/submit', [ClaimController::class, 'submit'])->name('submit');

        Route::post('claims', [ClaimController::class, 'store'])->name('store');

        Route::put('claims/{claim}', [ClaimController::class, 'update'])->name('update');

        Route::delete('claims/{claim}', [ClaimController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for manual bad order
     *
     * @return route
     */
    Route::name('badOrders.')->group(function () {
        Route::get('bad-orders', [BadOrderController::class, 'index'])->name('index');
        Route::get('bad-orders/create', [BadOrderController::class, 'create'])->name('create');
        Route::get('bad-orders/edit/{badOrder}', [BadOrderController::class, 'edit'])->name('edit');
        Route::get('bad-orders/{badOrder}', [BadOrderController::class, 'show'])->name('show');
        Route::get('bad-orders/{badOrder}/print', [BadOrderController::class, 'badOrderPrint'])->name('badOrderPrint');

        Route::get('bad-orders/{badOrder}/cart-item', [BadOrderController::class, 'showCartItem'])->name('showCartItem');

        Route::get('bad-orders/{badOrder}/categories', [BadOrderController::class, 'categories'])->name('categories');
        Route::get('bad-orders/{badOrder}/items', [BadOrderController::class, 'items'])->name('items');
        Route::get('bad-orders/{badOrder}/suppliers', [BadOrderController::class, 'suppliers'])->name('suppliers');
        Route::get('bad-orders/{badOrder}/submit', [BadOrderController::class, 'submit'])->name('submit');

        Route::post('bad-orders', [BadOrderController::class, 'store'])->name('store');

        Route::put('bad-orders/{badOrder}', [BadOrderController::class, 'update'])->name('update');

        Route::delete('bad-orders/{badOrder}', [BadOrderController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for bad order items
     *
     * @return route
     */
    Route::name('badOrderItems.')->group(function () {
        Route::get('bad-orders/{badOrder}/bad-order-items/create', [BadOrderItemController::class, 'create'])->name('create');
        Route::get('bad-orders/{badOrder}/bad-order-items/edit/{badOrderItem}', [BadOrderItemController::class, 'edit'])->name('edit');

        Route::delete('bad-orders/{badOrder}/bad-order-items/{badOrderItem}', [BadOrderItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for account title
     *
     * @return route
     */
    Route::name('accountTitles.')->group(function () {
        Route::get('account-titles', [AccountTitleController::class, 'index'])->name('index');
        Route::get('account-titles/create', [AccountTitleController::class, 'create'])->name('create');
        Route::get('account-titles/edit/{accountTitle}', [AccountTitleController::class, 'edit'])->name('edit');
        Route::get('account-titles/{accountTitle}', [AccountTitleController::class, 'show'])->name('show');

        Route::post('account-titles', [AccountTitleController::class, 'store'])->name('store');

        Route::put('account-titles/{accountTitle}', [AccountTitleController::class, 'update'])->name('update');

        Route::delete('account-titles/{accountTitle}', [AccountTitleController::class, 'destroy'])->name('destroy');
    });

     /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('payrolls.')->group(function () {
        Route::get('payrolls', [PayrollController::class, 'index'])->name('index');
        Route::get('payrolls/create', [PayrollController::class, 'create'])->name('create');
        Route::get('payrolls/edit/{payroll}', [PayrollController::class, 'edit'])->name('edit');
        Route::get('payrolls/{payroll}', [PayrollController::class, 'show'])->name('show');
        Route::get('payrolls/{payroll}/submit', [PayrollController::class, 'submit'])->name('submit');

        Route::post('payrolls', [PayrollController::class, 'store'])->name('store');

        Route::put('payrolls/{payroll}', [PayrollController::class, 'update'])->name('update');

        Route::delete('payrolls/{payroll}', [PayrollController::class, 'destroy'])->name('destroy');
    });

     /**
     * Routes for payslip
     *
     * @return route
     */
    Route::name('payslips.')->group(function () {
        Route::get('payrolls/{payroll}/payslip/create', [PayslipController::class, 'create'])->name('create');
        Route::get('payrolls/{payroll}/payslip/edit/{payslip}', [PayslipController::class, 'edit'])->name('edit');
        Route::get('payrolls/{payroll}/payslip/{payslip}', [PayslipController::class, 'show'])->name('show');

        Route::post('payrolls/{payroll}/payslip', [PayslipController::class, 'store'])->name('store');
        Route::post('payrolls/{payroll}/payslip/{payslip}/employee-benefit', [PayslipController::class, 'attachEmployeeBenefitStore'])->name('attachEmployeeBenefitStore');

        Route::put('payrolls/{payroll}/payslip/{payslip}', [PayslipController::class, 'update'])->name('update');

        Route::delete('payrolls/{payroll}/payslip/{payslip}', [PayslipController::class, 'destroy'])->name('destroy');
        Route::delete('payrolls/{payroll}/payslip/{payslip}/employee-benefit/{employeeBenefit}', [PayslipController::class, 'detachEmployeeBenefit'])->name('detachEmployeeBenefit');
    });

    /**
     * Routes for DTR
     *
     * @return route
     */
    Route::name('dateTimeRecords.')->group(function () {
        Route::get('payrolls/{payroll}/payslip/{payslip}/date-time-record/create', [DateTimeRecordController::class, 'create'])->name('create');
        Route::get('payrolls/{payroll}/payslip/{payslip}/date-time-record/edit/{dateTimeRecord}', [DateTimeRecordController::class, 'edit'])->name('edit');
        Route::get('payrolls/{payroll}/payslip/{payslip}/date-time-record/{dateTimeRecord}', [DateTimeRecordController::class, 'show'])->name('show');

        Route::post('payrolls/{payroll}/payslip/{payslip}/date-time-record', [DateTimeRecordController::class, 'store'])->name('store');

        Route::put('payrolls/{payroll}/payslip/{payslip}/date-time-record/{dateTimeRecord}', [DateTimeRecordController::class, 'update'])->name('update');

        Route::delete('payrolls/{payroll}/payslip/{payslip}/date-time-record/{dateTimeRecord}', [DateTimeRecordController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('supplierReports.')->group(function () {
        Route::get('supplier-reports', [SupplierReportController::class, 'index'])->name('index');
        Route::get('supplier-reports/export', [SupplierReportController::class, 'export'])->name('export');
        Route::get('supplier-reports/{item}/sales-by-item-details', [SupplierReportController::class, 'salesByItemDetails'])->name('salesByItemDetails');
        Route::get('supplier-reports/customer-sales-report/export', [SupplierReportController::class, 'exportCustomerSalesReport'])->name('exportCustomerSalesReport');
        Route::get('supplier-reports/supplier-channel/export', [SupplierReportController::class, 'exportSupplierChannel'])->name('exportSupplierChannel');
        Route::get('supplier-reports/supplier-area/export', [SupplierReportController::class, 'exportSupplierArea'])->name('exportSupplierArea');
    });

    /**
     * Routes for App Discount
     *
     * @return route
     */
    Route::name('appDiscounts.')->group(function () {
        Route::get('app-discounts', [AppDiscountController::class, 'index'])->name('index');
        Route::get('app-discounts/create', [AppDiscountController::class, 'create'])->name('create');
        Route::get('app-discounts/edit/{appDiscount}', [AppDiscountController::class, 'edit'])->name('edit');
        Route::get('app-discounts/{appDiscount}', [AppDiscountController::class, 'show'])->name('show');

        Route::post('app-discounts', [AppDiscountController::class, 'store'])->name('store');

        Route::put('app-discounts/{appDiscount}', [AppDiscountController::class, 'update'])->name('update');

        Route::delete('app-discounts/{appDiscount}', [AppDiscountController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for App Discount
     *
     * @return route
     */
    Route::name('teams.')->group(function () {
        Route::get('teams', [TeamController::class, 'index'])->name('index');
        Route::get('teams/create', [TeamController::class, 'create'])->name('create');
        Route::get('teams/edit/{team}', [TeamController::class, 'edit'])->name('edit');
        Route::get('teams/{team}', [TeamController::class, 'show'])->name('show');
        Route::get('teams/{team}/users/attach', [TeamController::class, 'attachUserForm'])->name('attachUserForm');

        Route::post('teams', [TeamController::class, 'store'])->name('store');
        Route::post('teams/{team}/user', [TeamController::class, 'attachUserStore'])->name('attachUserStore');

        Route::put('teams/{team}', [TeamController::class, 'update'])->name('update');

        Route::delete('teams/{team}', [TeamController::class, 'destroy'])->name('destroy');
        Route::delete('teams/{team}/user/{user}/detach', [TeamController::class, 'detachUser'])->name('detachUser');
    });

    Route::name('variants.')->group(function() {
        Route::get('variants', [VariantController::class, 'index'])->name('index');
        Route::get('variants/create', [VariantController::class, 'create'])->name('create');
        Route::get('variants/{variant}/edit', [VariantController::class, 'edit'])->name('edit');
        Route::get('variants/{variant}', [VariantController::class, 'show'])->name('show');

        Route::delete('variants/{variant}', [VariantController::class, 'destroy'])->name('destroy');
    });

    Route::name('itemVariants.')->group(function() {
        Route::get('items/{item}/item-variants/create', [ItemVariantController::class, 'create'])->name('create');
        Route::get('items/{item}/item-variants/variants', [ItemVariantController::class, 'variants'])->name('variants');
        Route::get('items/{item}/item-variants/{itemVariant}/edit', [ItemVariantController::class, 'edit'])->name('edit');
        Route::get('items/{item}/item-variants/{itemVariant}', [ItemVariantController::class, 'show'])->name('show');

        Route::delete('items/{item}/item-variants/{itemVariant}', [ItemVariantController::class, 'destroy'])->name('destroy');
    });

    Route::name('modifiers.')->group(function() {
        Route::get('modifiers', [ModifierController::class, 'index'])->name('index');
        Route::get('modifiers/create', [ModifierController::class, 'create'])->name('create');
        Route::get('modifiers/{modifier}/edit', [ModifierController::class, 'edit'])->name('edit');
        Route::get('modifiers/{modifier}', [ModifierController::class, 'show'])->name('show');

        Route::delete('modifiers/{modifier}', [ModifierController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for Announcement
     *
     * @return route
     */
    Route::name('announcements.')->group(function () {
        Route::get('announcements', [AnnouncementController::class, 'index'])->name('index');
        Route::get('announcements/create', [AnnouncementController::class, 'create'])->name('create');
        Route::get('announcements/edit/{announcement}', [AnnouncementController::class, 'edit'])->name('edit');
        Route::get('announcements/{announcement}', [AnnouncementController::class, 'show'])->name('show');

        Route::post('announcements', [AnnouncementController::class, 'store'])->name('store');

        Route::put('announcements/{announcement}', [AnnouncementController::class, 'update'])->name('update');

        Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for modifier items
     * 
     * @return route
     */
    Route::name('modifierItems.')->group(function () {
        Route::get('modifiers/{modifier}/modifier-items/create', [ModifierItemController::class, 'create'])->name('create');
        Route::get('modifiers/{modifier}/modifier-items/edit/{modifierItem}', [ModifierItemController::class, 'edit'])->name('edit');

        Route::post('modifiers/{modifier}/modifier-items', [ModifierItemController::class, 'store'])->name('store');
        
        Route::put('modifiers/{modifier}/modifier-items/{modifierItem}', [ModifierItemController::class, 'update'])->name('update');

        Route::delete('modifiers/{modifier}/modifier-item/{modifierItem}', [ModifierItemController::class, 'destroy'])->name('destroy');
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

    Route::get('{route}/{id}/document/attachProfilePhotoForm', [MediaController::class, 'attachProfilePhotoForm'])->name('medias.attachProfilePhotoForm');
    Route::post('{route}/{id}/profile-photo', [MediaController::class, 'attachProfilePhotoStore'])->name('medias.attachProfilePhotoStore');
    Route::get('{route}/{id}/profile-photo/{profilePhoto}/detachProfile', [MediaController::class, 'detachProfilePhoto'])->name('medias.detachProfilePhoto');
});
