<?php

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
use App\Http\Controllers\ToolController;
use App\Http\Controllers\AdjustmentController;
use App\Http\Controllers\AdjustmentRequestController;
use App\Http\Controllers\AdjustmentRequestItemController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AppDiscountController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ClaimTypeController;
use App\Http\Controllers\BadOrderController;
use App\Http\Controllers\BadOrderItemController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowerGroupController;
use App\Http\Controllers\SummaryReportController;
use App\Http\Controllers\DeductionController;
use App\Http\Controllers\CollectionTransactionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\EmployeeBenefitController;
use App\Http\Controllers\EmployeeBenefitTypeController;
use App\Http\Controllers\PayableController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeJobController;
use App\Http\Controllers\EmployeeRateController;
use App\Http\Controllers\EmployeeShiftController;
use App\Http\Controllers\EmployeeShiftHolidayController;
use App\Http\Controllers\ItemIngredientController;
use App\Http\Controllers\PayableTransactionController;
use App\Http\Controllers\InventoryWithdrawalController;
use App\Http\Controllers\PurchasePlanningController;
use App\Http\Controllers\FloatingInventoryController;
use App\Http\Controllers\ItemVariantController;
use App\Http\Controllers\ModifierController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\PettyCashController;
use App\Http\Controllers\PettyCashDisbursementController;
use App\Http\Controllers\ReasonController;
use App\Http\Controllers\BankTransactionController;


use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\BadOrder;
use App\Models\BadOrderItem;
use App\Models\Barangay;
use App\Http\Controllers\SupplierReportController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\WalletController;
use App\Models\Announcement;
use App\Models\AppDiscount;
use App\Models\BatchDelivery;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\CartItem;
use App\Models\ChartOfAccount;
use App\Models\Claim;
use App\Models\ClaimType;
use App\Models\CustomerCategory;
use App\Models\Debt;
use App\Models\Deduction;
use App\Models\Delivery;
use App\Models\Department;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeBenefitType;
use App\Models\EmployeeJob;
use App\Models\EmployeeRate;
use App\Models\EmployeeShift;
use App\Models\EndingInventory;
use App\Models\ExpiredInventory;
use App\Models\FloatingInventory;
use App\Models\InventoryAdjustment;
use App\Models\InventoryCountDiscrepancy;
use App\Models\InventoryWithdrawal;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use App\Models\Modifier;
use App\Models\Municipality;
use App\Models\Package;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\Payment;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use App\Models\Pricing;
use App\Models\PricingItem;
use App\Models\PurchaseOrderItem;
use App\Models\PurchasePlanning;
use App\Models\PurchaseRequestItem;
use App\Models\Reason;
use App\Models\Receipt;
use App\Models\ReceiptEntry;
use App\Models\Section;
use App\Models\Size;
use App\Models\SupplierDiscount;
use App\Models\SupplierItem;
use App\Models\Table;
use App\Models\Team;
use App\Models\Trucking;
use App\Models\Variant;
use App\Models\Warehouse;
use App\Models\ServiceCharge;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\CalenderController;
use App\Http\Controllers\CashAdvanceController;
use App\Http\Controllers\CollateralTypeController;
use App\Http\Controllers\ComparativeSalesController;
use App\Http\Controllers\CustomerDivisionController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\DocumentHistoryController;
use App\Http\Controllers\EmployeeAllowanceController;
use App\Http\Controllers\EmployeeCommissionController;
use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\EmployeeLoanController;
use App\Http\Controllers\GeneralInventoryController;
use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\InventoryWithdrawalGroupController;
use App\Http\Controllers\InventoryWithdrawalItemController;
use App\Http\Controllers\ManagerCodeController;
use App\Http\Controllers\ManualJournalController;
use App\Http\Controllers\MaterialReceivingReportController;
use App\Http\Controllers\MerchandiserController;
use App\Http\Controllers\NetworkFlowOperationController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\PayslipDeductionTypeController;
use App\Http\Controllers\PrintableTemplateController;
use App\Http\Controllers\PurchaseDashboardController;
use App\Http\Controllers\PurchaseQuotationController;
use App\Http\Controllers\PurchaseQuotationItemController;
use App\Http\Controllers\ReceiptNumberLogController;
use App\Http\Controllers\SalespersonController;
use App\Http\Controllers\SalespersonTargetSaleController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\SalesReturnItemController;
use App\Http\Controllers\ServiceChargeController;
use App\Http\Controllers\SubscriptionPaymentController;
use App\Http\Controllers\TaskController;
use App\Models\Collection;
use App\Models\GeneralInventory;
use App\Models\InventoryTransaction;
use App\Models\PurchaseQuotationItem;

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
    Route::get('/restricted', [DashboardController::class, 'restricted'])->name('restricted');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('/under-maintenance', [DashboardController::class, 'maintenance'])->name('maintenance');
});

Route::group(['middleware' => ['auth', 'checkSuspended', 'checkMaintenance']], function () {
    Route::name('subscriptionPayments.')->group(function () {
        Route::get('subscription-payments', [SubscriptionPaymentController::class, 'index'])->name('index');
        Route::get('subscription-payments/{subscriptionPayment}', [SubscriptionPaymentController::class, 'show'])->name('show');
    });
});

Route::group(['middleware' => ['auth', 'checkSuspended', 'checkRestriction', 'checkMaintenance']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('cart-items', [DashboardController::class, 'cartItems'])->middleware('can:viewAny,' . CartItem::class)->name('dashboard.cartItems');
    Route::get('cart-items/export', [DashboardController::class, 'exportCartItems'])->name('dashboard.exportCartItems');

    /**
     * Routes for Brand model.
     */
    Route::name('brands.')->group(function () {
        Route::get('brands', [BrandController::class, 'index'])->middleware('can:viewAny,' . Brand::class)->name('index');
        Route::get('brands/{brand}', [BrandController::class, 'show'])->middleware('can:view,brand')->name('show');

        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->middleware('can:forceDelete,brand')->name('destroy');
    });

    /**
     * Routes for Category model.
     */
    Route::name('categories.')->group(function () {
        Route::get('categories', [CategoryController::class, 'index'])->middleware('can:viewAny,' . Category::class)->name('index');
        Route::get('categories/{category}', [CategoryController::class, 'show'])->middleware('can:view,category')->name('show');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('can:forceDelete,category')->name('destroy');
    });

    /**
     * Routes for company details
     */
    Route::name('companyDetails.')->group(function () {
        Route::get('company-details', [CompanyDetailController::class, 'index'])->middleware('can:viewAny,' . CompanyDetail::class)->name('index');
    });

    Route::get('purchase-order-details', [CompanyDetailController::class, 'purchaseOrderDetails'])->middleware('can:viewAny,' . CompanyDetail::class)->name('companyPurchaseOrderDetails.purchaseOrderDetails');

    Route::get('receipt-details', [CompanyDetailController::class, 'receiptDetails'])->middleware('can:viewAny,' . CompanyDetail::class)->name('companyReceiptDetails.receiptDetails');

    /**
     * Routes of manufacturers.
     */
    Route::name('manufacturers.')->group(function () {
        Route::get('manufacturers', [ManufacturerController::class, 'index'])->middleware('can:viewAny,' . Manufacturer::class)->name('index');
        Route::get('manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])->middleware('can:view,manufacturer')->name('show');
        Route::get('manufacturers/{manufacturer}/item/attach', [ManufacturerController::class, 'attachItemForm'])->middleware('can:update,manufacturer')->name('attachItemForm');

        Route::post('manufacturers/{manufacturer}/item', [ManufacturerController::class, 'attachItemStore'])->middleware('can:update,manufacturer')->name('attachItemStore');

        Route::delete('manufacturers/{manufacturer}', [ManufacturerController::class, 'destroy'])->middleware('can:forceDelete,manufacturer')->name('destroy');
        Route::delete('manufacturers/{manufacturer}/item/{item}/detach', [ManufacturerController::class, 'detachItem'])->middleware('can:update,manufacturer')->name('detachItem');
    });

    /**
     * Routes of merchandisers.
     */
    Route::name('merchandisers.')->group(function () {
        Route::get('merchandisers', [MerchandiserController::class, 'index'])->name('index');
        Route::get('merchandisers/users', [MerchandiserController::class, 'users'])->name('users');
        Route::get('merchandisers/select-customers', [MerchandiserController::class, 'selectCustomers'])->name('selectCustomers');
        Route::get('merchandisers/select-items', [MerchandiserController::class, 'selectItems'])->name('selectItems');
        Route::get('merchandisers/customers/{customer}/carts', [MerchandiserController::class, 'selectCarts'])->name('selectCarts');
        Route::get('merchandisers/{merchandiser}', [MerchandiserController::class, 'show'])->name('show');
        Route::get('merchandisers/{merchandiser}/customers', [MerchandiserController::class, 'customers'])->name('customers');
        Route::get('merchandisers/{merchandiser}/purchase-orders', [MerchandiserController::class, 'purchaseOrders'])->name('purchaseOrders');
        Route::get('merchandisers/{merchandiser}/purchase-orders/{merchandiserPurchaseOrder}/purchase-order-items', [MerchandiserController::class, 'purchaseOrderItems'])->name('purchaseOrderItems');
        Route::get('merchandisers/{merchandiser}/customers/{merchandiserCustomer}/items', [MerchandiserController::class, 'customerDetails'])->name('customerDetails');
        Route::get('merchandisers/{merchandiser}/customers/{merchandiserCustomer}/items/{merchandiserCustomerItem}/inventories', [MerchandiserController::class, 'inventories'])->name('inventories');
    });

    /**
     * Routes for sections.
     */
    Route::name('sections.')->group(function () {
        Route::get('sections', [SectionController::class, 'index'])->middleware('can:viewAny,' . Section::class)->name('index');
        Route::get('sections/{section}', [SectionController::class, 'show'])->middleware('can:view,section')->name('show');

        Route::delete('sections/{section}', [SectionController::class, 'destroy'])->middleware('can:forceDelete,section')->name('destroy');
    });

    Route::name('endingInventories.')->group(function () {
        Route::get('ending-inventories', [EndingInventoryController::class, 'index'])->middleware('can:viewAny,' . EndingInventory::class)->name('index');
        Route::get('ending-inventories/edit/{endingInventory}', [EndingInventoryController::class, 'edit'])->middleware('can:update,endingInventory')->name('edit');
        Route::get('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'show'])->middleware('can:view,endingInventory')->name('show');
        Route::get('ending-inventories/{endingInventory}/item-ending-inventories/export', [EndingInventoryController::class, 'export'])->middleware('can:view,endingInventory')->name('export');

        Route::post('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'update'])->middleware('can:update,endingInventory')->name('update');

        Route::delete('ending-inventories/{endingInventory}', [EndingInventoryController::class, 'destroy'])->middleware('can:forceDelete,endingInventory')->name('destroy');
    });

    Route::name('generalInventories.')->group(function() {
      Route::get('general-inventories', [GeneralInventoryController::class, 'index'])->middleware('can:viewAny,' . GeneralInventory::class)->name('index');
    });

    Route::name('inventoryTransactions.')->group(function () {
        Route::get('inventory-transactions', [InventoryTransactionController::class, 'index'])->middleware('can:viewAny,' . InventoryTransaction::class)->name('index');
        Route::get('inventory-transactions/items', [InventoryTransactionController::class, 'items'])->middleware('can:viewAny,' . InventoryTransaction::class)->name('items');
        Route::get('inventory-transactions/users', [InventoryTransactionController::class, 'users'])->middleware('can:viewAny,' . InventoryTransaction::class)->name('users');
        Route::get('inventory-transactions/sources', [InventoryTransactionController::class, 'sources'])->middleware('can:viewAny,' . InventoryTransaction::class)->name('sources');
        Route::get('inventory-transactions/brands', [InventoryTransactionController::class, 'brands'])->middleware('can:viewAny,' . InventoryTransaction::class)->name('brands');
    });

    /**
     * Routes for inventories.
     */
    Route::name('inventories.')->group(function () {
        Route::get('inventories', [InventoryController::class, 'index'])->middleware('can:viewAny,' . Inventory::class)->name('index');
        Route::get('inventories/valuation', [InventoryController::class, 'valuation'])->middleware('can:viewValuation,' . Inventory::class)->name('valuation');
        Route::get('inventories/valuation-statistics', [InventoryController::class, 'valuationStatistics'])->name('valuationStatistics');
        Route::get('inventories/brands', [InventoryController::class, 'brands'])->name('brands');
        Route::get('inventories/suppliers', [InventoryController::class, 'suppliers'])->name('suppliers');
        Route::get('inventories/items', [InventoryController::class, 'items'])->name('items');
        Route::get('inventories/purchase-orders', [InventoryController::class, 'purchaseOrders'])->name('purchaseOrders');
        Route::get('inventories/reorder-point', [InventoryController::class, 'reorderPoint'])->name('reorderPoint');
        Route::get('inventories/stocking-level-monitoring', [InventoryController::class, 'stockingLevelMonitoring'])->name('stockingLevelMonitoring');
        Route::get('inventories/valuation/{item}', [InventoryController::class, 'valuationDetails'])->middleware('can:viewAny,' . Inventory::class)->name('valuationDetails');
        Route::get('inventories/expiryWatcher', [InventoryController::class, 'expiryWatcher'])->middleware('can:viewAny,' . Inventory::class)->name('expiryWatcher');
        Route::get('inventories/create', [InventoryController::class, 'create'])->middleware('can:create,' . Inventory::class)->name('create');
        Route::get('inventories/export', [InventoryController::class, 'export'])->middleware('can:viewAny,' . Inventory::class)->name('export');
        Route::get('inventories/import', [InventoryController::class, 'importForm'])->middleware('can:viewAny,' . Inventory::class)->name('importForm');
        Route::get('inventories/warehouses', [InventoryController::class, 'warehouses'])->middleware('can:view,inventory')->name('warehouses');
        Route::get('inventories/item/{item}', [InventoryController::class, 'item'])->middleware('can:viewAny,' . Inventory::class)->name('item');
        Route::get('inventories/not-served-items/{item}', [InventoryController::class, 'notServedItemDetails'])->middleware('can:viewAny,' . Inventory::class)->name('notServedItemDetails');
        Route::get('inventories/{inventory}', [InventoryController::class, 'show'])->middleware('can:view,inventory')->name('show');
        Route::get('inventories/{inventory}/edit', [InventoryController::class, 'edit'])->middleware('can:update,inventory')->name('edit');
        Route::get('inventories/{inventory}/split-inventory', [InventoryController::class, 'splitInventory'])->name('splitInventory');
        Route::get('inventories/{inventory}/lot/attach', [InventoryController::class, 'attachLotForm'])->middleware('can:update,inventory')->name('attachLotForm');
        Route::get('inventories/{inventory}/shelve/attach', [InventoryController::class, 'attachShelveForm'])->middleware('can:update,inventory')->name('attachShelveForm');
        Route::get('inventories/{inventory}/waybill/attach', [InventoryController::class, 'attachWaybillForm'])->middleware('can:update,inventory')->name('attachWaybillForm');
        Route::get('inventories/{inventory}/warehouses/attach', [InventoryController::class, 'attachWarehouseForm'])->middleware('can:update,inventory')->name('attachWarehouseForm');
        Route::get('inventories/{inventory}/warehouses/detach', [InventoryController::class, 'detachWarehouse'])->middleware('can:update,inventory')->name('detachWarehouse');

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
        Route::get('truckings/{trucking}', [TruckingController::class, 'show'])->middleware('can:view,trucking')->name('show');
        Route::get('truckings/{trucking}/trucking-items/ending-inventory', [TruckingController::class, 'endingInventory'])->middleware('can:view,trucking')->name('endingInventory');
        Route::get('truckings/{trucking}/batch-delivery/attach', [TruckingController::class, 'attachBatchDeliveryForm'])->middleware('can:update,trucking')->name('attachBatchDeliveryForm');
        Route::get('truckings/{trucking}/carts/{cart}', [TruckingController::class, 'cart'])->middleware('can:view,trucking')->name('cart');
        Route::get('truckings/{trucking}/trucking-report', [TruckingController::class, 'truckingReport'])->middleware('can:view,trucking')->name('truckingReport');
        Route::get('truckings/{trucking}/trucking-items/ending-inventory/ending-inventory-report', [TruckingController::class, 'endingInventoryReport'])->middleware('can:view,trucking')->name('endingInventoryReport');
        Route::get('truckings/{trucking}/employee/attach', [TruckingController::class, 'attachEmployeeForm'])->middleware('can:update,trucking')->name('attachEmployeeForm');
        Route::get('truckings/{trucking}/trucking-items/export', [TruckingController::class, 'export'])->middleware('can:view,trucking')->name('export');

        Route::post('truckings/{trucking}/batch-delivery', [TruckingController::class, 'attachBatchDeliveryStore'])->middleware('can:update,trucking')->name('attachBatchDeliveryStore');
        Route::post('truckings/{trucking}/employee', [TruckingController::class, 'attachEmployeeStore'])->middleware('can:update,trucking')->name('attachEmployeeStore');

        Route::delete('truckings/{trucking}', [TruckingController::class, 'destroy'])->middleware('can:forceDelete,trucking')->name('destroy');
        Route::delete('truckings/{trucking}/batch-delivery/{batchDelivery}/detach', [TruckingController::class, 'detachBatchDelivery'])->middleware('can:update,trucking')->name('detachBatchDelivery');
    });

    Route::name('comparativeSales.')->group(function () {
        Route::get('comparative-sales', [ComparativeSalesController::class, 'index'])->name('index');
        Route::get('comparative-sales/items', [ComparativeSalesController::class, 'items'])->name('items');
        Route::get('comparative-sales/customers', [ComparativeSalesController::class, 'customers'])->name('customers');
    });

    /**
     * Routes or collections.
     *
     * @return route
     */
    Route::name('collections.')->group(function () {
        Route::get('collections', [CollectionController::class, 'index'])->middleware('can:viewAny,' . Customer::class)->name('index');
        Route::get('collections/collection-transactions', [CollectionController::class, 'collectionTransactions'])->middleware('can:viewAny,' . Customer::class)->name('collectionTransactions');
        Route::get('collections/cancelled-transactions', [CollectionTransactionController::class, 'getCancelledTransactions'])->name('getCancelledTransactions');
        Route::get('collections/cancelled-transactions/{id}/details', [CollectionTransactionController::class, 'getCancelledTransactionDetails'])->name('getCancelledTransactionDetails');
        Route::get('collections/customer-groups', [CollectionController::class, 'customerGroups'])->name('customerGroups');
        Route::get('collections/customer-groups/{customerGroup}/details', [CollectionController::class, 'customerGroupDetails'])->name('customerGroupDetails');
        Route::get('collections/customers/{customer}/transactions/loans', [CollectionController::class, 'loans'])->name('loans');
        Route::get('collections/customers/{customer}/transactions/collection-groups', [CollectionController::class, 'getCollectionGroups'])->name('getCollectionGroups');
        Route::get('collections/statement-of-accounts', [CollectionController::class, 'statementOfAccounts'])->middleware('can:viewAny,' . Customer::class)->name('statementOfAccounts');
        Route::get('collections/aging-receivable-accounts', [CollectionController::class, 'viewAgingReceivableAccounts'])->name('viewAgingReceivableAccounts');
        Route::get('collections/collection-groups', [CollectionController::class, 'renderCollectionGroups'])->name('renderCollectionGroups');
        Route::get('collections/collection-transactions/customers', [CollectionController::class, 'customers'])->name('customers');
        Route::get('collections/collection-transactions/export', [CollectionController::class, 'exportCollectionTransactions'])->middleware('can:viewAny,' . Customer::class)->name('exportCollectionTransactions');
        Route::get('collections/customers/{customer}/transactions', [CollectionController::class, 'transactions'])->middleware('can:view,customer')->name('transactions');
        Route::get('collections/customers/{customer}/collection-groups', [CollectionController::class, 'collectionGroups'])->middleware('can:view,customer')->name('collectionGroups');
        Route::get('collections/customers/{customer}/transactions/{collectionTransaction}/details', [CollectionController::class, 'transactionDetails'])->name('transactionDetails');
        Route::get('collections/{collection}/collection-transactions/{collectionTransaction}/histories', [CollectionController::class, 'histories'])->middleware('can:viewAny,' . Customer::class)->name('histories');
        Route::get('collections/export', [CollectionController::class, 'exportCollection'])->middleware('can:viewAny,' . Collection::class)->name('exportCollection');
        Route::get('collections/{collection}/collection-transactions/{collectionTransaction}/payments', [CollectionTransactionController::class, 'payments'])->middleware('can:viewAny,' . Customer::class)->name('payments');
        Route::get('collections/{collection}/collection-transactions/{collectionTransaction}/payment-details', [CollectionTransactionController::class, 'paymentDetails'])->name('paymentDetails');
        Route::get('collections/{collection}/type/{type}/collection-groups/{collectionGroup}/export', [CollectionTransactionController::class, 'export'])->middleware('can:viewAny,' . Customer::class)->name('export');
        Route::get('collections/sales-person/{salesPerson}/export-statement-of-account', [CollectionController::class, 'exportStatementOfAccount'])->middleware('can:viewAny,' . Customer::class)->name('exportStatementOfAccount');
        Route::get('collections/customers/{customer}/transactions/cancel/{collectionTransaction}', [CollectionTransactionController::class, 'cancel'])->middleware('can:view,customer')->name('cancel');

        Route::get('collections/receivables-vs-collections-chart/{year}', [CollectionController::class, 'receivablesVsCollectionsChart'])->name('receivablesVsCollectionsChart');
    });

    /**
     * Routes for shelves.
     *
     * @return route
     */
    Route::name('shelves.')->group(function () {
        Route::get('shelves', [ShelveController::class, 'index'])->middleware('can:viewAny,' . Shelve::class)->name('index');
        Route::get('shelves/{shelve}', [ShelveController::class, 'show'])->middleware('can:view,shelve')->name('show');
        Route::get('shelves/{shelve}/inventory/attach', [ShelveController::class, 'attachInventoryForm'])->middleware('can:update,shelve')->name('attachInventoryForm');

        Route::post('shelves/{shelve}/inventory', [ShelveController::class, 'attachInventoryStore'])->middleware('can:update,shelve')->name('attachInventoryStore');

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
        Route::get('customers/municipalities', [CustomerController::class, 'municipalities'])->name('municipalities');
        Route::get('customers/customer-categories', [CustomerController::class, 'customerCategories'])->name('customerCategories');
        Route::get('customers/pricings', [CustomerController::class, 'pricings'])->name('pricings');
        Route::get('customers/customer-groups', [CustomerController::class, 'customerGroups'])->name('customerGroups');
        Route::get('customers/filter-customer-groups', [CustomerController::class, 'getCustomerGroups'])->name('getCustomerGroups');
        Route::get('customers/export', [CustomerController::class, 'export'])->middleware('can:viewAny,' . Customer::class)->name('export');
        Route::get('customers/customerTransactionExport', [CustomerController::class, 'customerTransactionExport'])->middleware('can:viewAny,' . Customer::class)->name('customerTransactionExport');
        Route::get('customers/importForm', [CustomerController::class, 'importForm'])->middleware('can:create,' . Customer::class)->name('importForm');
        Route::get('customers/getAttributes', [CustomerController::class, 'getAttributes'])->middleware('can:viewAny,' . Customer::class)->name('getAttributes');
        Route::get('customers/municipality/{municipality}/barangays', [CustomerController::class, 'barangays'])->name('barangays');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->middleware('can:view,customer')->name('show');
        Route::get('customers/{customer}/comments', [CustomerController::class, 'comments'])->name('comments');
        Route::get('customers/{customer}/purchase-order/attach', [CustomerController::class, 'attachPurchaseOrderForm'])->middleware('can:update,customer')->name('attachPurchaseOrderForm');
        Route::get('customers/{customer}/pricings/attach', [CustomerController::class, 'attachPricingForm'])->middleware('can:update,customer')->name('attachPricingForm');
        Route::get('customers/{customer}/wallet', [CustomerController::class, 'wallet'])->middleware('can:view,customer')->name('wallet');

        Route::post('customers/{customer}/purchase-order', [CustomerController::class, 'attachPurchaseOrderStore'])->middleware('can:update,customer')->name('attachPurchaseOrderStore');
        Route::post('customers/{customer}/pricings', [CustomerController::class, 'attachPricingStore'])->middleware('can:update,customer')->name('attachPricingStore');
        Route::post('customers/import', [CustomerController::class, 'import'])->middleware('can:create,' . Customer::class)->name('import');

        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->middleware('can:forceDelete,customer')->name('destroy');
        Route::delete('customers/{customer}/pricings/{pricing}/detach-pricing', [CustomerController::class, 'detachPricing'])->middleware('can:update,customer')->name('detachPricing');
    });

    /**
     * Routes for Customer Category model.
     */
    Route::name('customerGroups.')->group(function () {
        Route::get('customer-groups', [CustomerGroupController::class, 'index'])->name('index');
        Route::get('customer-groups/{customerGroup}', [CustomerGroupController::class, 'show'])->name('show');
    });

    /**
     * Routes for Customer Category model.
     */
    Route::name('customerCategories.')->group(function () {
        Route::get('customer-categories', [CustomerCategoryController::class, 'index'])->middleware('can:viewAny,' . CustomerCategory::class)->name('index');
        Route::get('customer-categories/{customerCategory}', [CustomerCategoryController::class, 'show'])->middleware('can:view,customerCategory')->name('show');

        Route::delete('customer-categories/{customerCategory}', [CustomerCategoryController::class, 'destroy'])->middleware('can:forceDelete,customerCategory')->name('destroy');
    });

    /**
     * Routes for Customer Category model.
     */
    Route::name('networkFlowOperations.')->group(function () {
        Route::get('network-flow-operations', [NetworkFlowOperationController::class, 'index'])->name('index');
        Route::get('network-flow-operations/carts', [NetworkFlowOperationController::class, 'selectCarts'])->name('selectCarts');
        Route::get('network-flow-operations/bank-transactions', [NetworkFlowOperationController::class, 'bankTransactions'])->name('bankTransactions');
        Route::get('network-flow-operations/{customer}/bad-orders', [NetworkFlowOperationController::class, 'badOrders'])->name('badOrders');
        Route::get('network-flow-operations/{customer}/sales-returns', [NetworkFlowOperationController::class, 'salesReturns'])->name('salesReturns');
    });

    /**
     * Routes for municipalitites.
     *
     * @return route
     */
    Route::name('municipalities.')->group(function () {
        Route::get('municipalities', [MunicipalityController::class, 'index'])->middleware('can:viewAny,' . Municipality::class)->name('index');
        Route::get('municipalities/{municipality}', [MunicipalityController::class, 'show'])->middleware('can:view,municipality')->name('show');

        Route::delete('municipalities/{municipality}', [MunicipalityController::class, 'destroy'])->middleware('can:forceDelete,municipality')->name('destroy');
    });

    Route::name('barangays.')->group(function () {
        Route::get('barangays', [BarangayController::class, 'index'])->middleware('can:viewAny,' . Barangay::class)->name('index');
        Route::get('barangays/municipalities', [BarangayController::class, 'municipalities'])->name('municipalities');
        Route::get('barangays/{barangay}', [BarangayController::class, 'show'])->middleware('can:view,barangay')->name('show');

        Route::delete('barangays/{barangay}', [BarangayController::class, 'destroy'])->middleware('can:forceDelete,barangay')->name('destroy');
    });

    Route::name('sizes.')->group(function () {
        Route::get('sizes', [SizeController::class, 'index'])->middleware('can:viewAny,' . Size::class)->name('index');
        Route::get('sizes/{size}/attach-item', [SizeController::class, 'attachItemForm'])->middleware('can:update,size')->name('attachItemForm');
        Route::get('sizes/{size}', [SizeController::class, 'show'])->middleware('can:view,size')->name('show');

        Route::post('sizes/{size}/attach-item', [SizeController::class, 'attachItemStore'])->middleware('can:update,size')->name('attachItemStore');

        Route::delete('sizes/{size}', [SizeController::class, 'destroy'])->middleware('can:forceDelete,size')->name('destroy');
        Route::delete('sizes/{size}/items/{item}', [SizeController::class, 'detachItem'])->middleware('can:update,size')->name('detachItem');
    });

    Route::name('pricings.')->group(function () {
        Route::get('pricings', [PricingController::class, 'index'])->middleware('can:viewAny,' . Pricing::class)->name('index');
        Route::get('pricings/{pricing}', [PricingController::class, 'show'])->middleware('can:view,pricing')->name('show');
        Route::get('pricings/{pricing}/pricing-items/export', [PricingController::class, 'export'])->middleware('can:view,trucking')->name('export');

        Route::delete('pricings/{pricing}', [PricingController::class, 'destroy'])->middleware('can:forceDelete,pricing')->name('destroy');
    });

    Route::name('pricingItems.')->group(function () {
        Route::get('pricings/{pricing}/pricing-item/create', [PricingItemController::class, 'create'])->middleware('can:create,' . PricingItem::class)->name('create');
        Route::get('pricings/{pricing}/items', [PricingItemController::class, 'items'])->name('items');
        Route::get('pricings/{pricing}/pricing-item/{pricingItem}/edit', [PricingItemController::class, 'edit'])->middleware('can:update,pricingItem')->name('edit');
        Route::get('pricings/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'show'])->middleware('can:view,pricingItem')->name('show');

        Route::post('pricings/{pricing}/pricing-item', [PricingItemController::class, 'store'])->middleware('can:create,' . PricingItem::class)->name('store');

        Route::put('pricings/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'update'])->middleware('can:update,pricingItem')->name('update');

        Route::delete('pricing/{pricing}/pricing-item/{pricingItem}', [PricingItemController::class, 'destroy'])->middleware('can:forceDelete,pricingItem')->name('destroy');
    });

    /**
     * Routes for suppliers.
     *
     * @return route
     */
    Route::name('suppliers.')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index'])->middleware('can:viewAny,' . Supplier::class)->name('index');
        Route::get('suppliers/create', [SupplierController::class, 'create'])->middleware('can:create,' . Supplier::class)->name('create');
        Route::get('suppliers/chart-of-accounts', [SupplierController::class, 'chartOfAccounts'])->name('chartOfAccounts');
        Route::get('suppliers/export', [SupplierController::class, 'export'])->middleware('can:viewAny,' . Supplier::class)->name('export');
        Route::get('suppliers/importForm', [SupplierController::class, 'importForm'])->middleware('can:create,' . Supplier::class)->name('importForm');
        Route::get('suppliers/items', [SupplierController::class, 'items'])->middleware('can:create,' . Supplier::class)->name('items');
        Route::get('suppliers/edit/{supplier}', [SupplierController::class, 'edit'])->middleware('can:update,supplier')->name('edit');
        Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('can:view,supplier')->name('show');
        Route::get('suppliers/{supplier}/users', [SupplierController::class, 'users'])->middleware('can:update,supplier')->name('users');
        Route::get('suppliers/{supplier}/items-inventory-activities', [SupplierController::class, 'itemsInventoryActivities'])->middleware('can:view,supplier')->name('itemsInventoryActivities');
        Route::get('suppliers/{supplier}/items-inventory-activities-data', [SupplierController::class, 'itemsInventoryActivitiesData'])->middleware('can:view,supplier')->name('itemsInventoryActivitiesData');
        Route::get('suppliers/{supplier}/supplier-items/export', [SupplierController::class, 'exportSupplierItem'])->middleware('can:viewAny,' . Supplier::class)->name('exportSupplierItem');
        Route::get('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderForm'])->middleware('can:update,supplier')->name('attachPurchaseOrderForm');

        Route::post('suppliers', [SupplierController::class, 'store'])->middleware('can:create,' . Supplier::class)->name('store');
        Route::post('suppliers/import', [SupplierController::class, 'import'])->middleware('can:create,' . Supplier::class)->name('import');
        Route::post('suppliers/{supplier}/purchase-orders/attach', [SupplierController::class, 'attachPurchaseOrderStore'])->middleware('can:update,supplier')->name('attachPurchaseOrderStore');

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
        Route::get('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'index'])->middleware('can:viewAny,' . SupplierItem::class)->name('index');
        Route::get('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'show'])->middleware('can:view,supplierItem')->name('show');

        Route::get('suppliers/{supplier}/supplier-items/create', [SupplierItemController::class, 'create'])->middleware('can:create,' . SupplierItem::class)->name('create');
        Route::get('suppliers/{supplier}/supplier-items/edit/{supplierItem}', [SupplierItemController::class, 'edit'])->middleware('can:update,supplierItem')->name('edit');

        Route::post('suppliers/{supplier}/supplier-items', [SupplierItemController::class, 'store'])->middleware('can:create,' . SupplierItem::class)->name('store');

        Route::put('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'update'])->middleware('can:update,supplierItem')->name('update');

        Route::delete('suppliers/{supplier}/supplier-items/{supplierItem}', [SupplierItemController::class, 'destroy'])->middleware('can:forceDelete,supplierItem')->name('destroy');
    });

    /**
     * Routes for purchase quotations.
     * 
     * @return route
     */
    Route::name('purchaseQuotations.')->group(function () {
        Route::get('purchase-quotations', [PurchaseQuotationController::class, 'index'])
            ->middleware('can:viewAny,' . PurchaseRequest::class)->name('index');
        Route::get('purchase-quotations/suppliers', [PurchaseQuotationController::class, 'suppliers'])->name('suppliers');
        Route::get('purchase-quotations/{purchaseQuotation}', [PurchaseQuotationController::class, 'show'])->name('show');
        Route::get('purchase-quotations/{purchaseQuotation}/print', [PurchaseQuotationController::class, 'print'])->name('print');
        Route::get('purchase-quotations/items/{item}/sizes', [PurchaseQuotationController::class, 'sizes'])->name('sizes');
        Route::get('purchase-quotations/{purchaseQuotation}/suppliers/{supplier}/supplier-items', [PurchaseQuotationController::class, 'items'])->name('supplierItems');
    });

    Route::name('purchaseQuotationItems.')->group(function () {
        Route::get('purchase-quotations/{purchaseQuotation}/purchase-quotation-items/create', [PurchaseQuotationItemController::class, 'create'])
            ->middleware('can:create,' . PurchaseQuotationItem::class)->name('create');
        Route::get('purchase-quotations/{purchaseQuotation}/purchase-quotation-items/{purchaseQuotationItem}/edit', [PurchaseQuotationItemController::class, 'edit'])
            ->middleware('can:update,purchaseQuotationItem')->name('edit');
    });

    /**
     * Routes for purchase requests.
     *
     * @return route
     */
    Route::name('purchaseRequests.')->group(function () {
        Route::get('purchase-requests', [PurchaseRequestController::class, 'index'])->middleware('can:viewAny,' . PurchaseRequest::class)->name('index');
        Route::get('purchase-requests/create', [PurchaseRequestController::class, 'create'])->middleware('can:create,' . PurchaseRequest::class)->name('create');
        Route::get('purchase-requests/suppliers', [PurchaseRequestController::class, 'suppliers'])->name('suppliers');
        Route::get('purchase-requests/edit/{purchaseRequest}', [PurchaseRequestController::class, 'edit'])->middleware('can:update,purchaseRequest')->name('edit');
        Route::get('purchase-requests/{purchaseRequest}/comment', [PurchaseRequestController::class, 'comment'])->middleware('can:update,purchaseRequest')->name('comment');
        Route::get('purchase-requests/{purchaseRequest}/calculate-volume', [PurchaseRequestController::class, 'calculateVolume'])->middleware('can:update,purchaseRequest')->name('calculateVolume');
        Route::get('purchase-requests/{purchaseRequest}/calculate-weight', [PurchaseRequestController::class, 'calculateWeight'])->middleware('can:update,purchaseRequest')->name('calculateWeight');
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
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/create', [PurchaseRequestItemController::class, 'create'])->middleware('can:create,' . PurchaseRequestItem::class)->name('create');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/items', [PurchaseRequestItemController::class, 'items'])->name('items');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/edit/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'edit'])->middleware('can:update,purchaseRequestItem')->name('edit');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'show'])->middleware('can:view,purchaseRequestItem')->name('show');
        Route::get('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'show'])->middleware('can:view,purchaseRequestItem')->name('show');

        Route::post('purchase-requests/{purchaseRequest}/purchase-request-items', [PurchaseRequestItemController::class, 'store'])->middleware('can:create,' . PurchaseRequestItem::class)->name('store');

        Route::put('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'update'])->middleware('can:update,purchaseRequestItem')->name('update');

        Route::delete('purchase-requests/{purchaseRequest}/purchase-request-items/{purchaseRequestItem}', [PurchaseRequestItemController::class, 'destroy'])->middleware('can:delete,purchaseRequestItem')->name('destroy');
    });

    /**
     * Routes for purchase orders.
     *
     * @return route
     */
    Route::name('purchaseOrders.')->group(function () {
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('index');
        Route::get('purchase-orders/suppliers', [PurchaseOrderController::class, 'suppliers'])->name('suppliers');
        Route::get('purchase-orders/export', [PurchaseOrderController::class, 'exportPurchaseOrders'])->name('exportPurchaseOrders');
        Route::get('purchase-orders/dues', [PurchaseOrderController::class, 'dues'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('dues');
        Route::get('purchase-orders/paid', [PurchaseOrderController::class, 'paid'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('paid');
        Route::get('purchase-orders/pending', [PurchaseOrderController::class, 'pending'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('pending');
        Route::get('purchase-orders/delivery', [PurchaseOrderController::class, 'delivery'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('delivery');
        Route::get('purchase-orders/edit/{purchaseOrder}', [PurchaseOrderController::class, 'edit'])->middleware('can:update,purchaseOrder')->name('edit');
        Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->middleware('can:view,purchaseOrder')->name('show');
        Route::get('purchase-orders/{purchaseOrder}/refresh-discounts', [PurchaseOrderController::class, 'refreshDiscounts'])->middleware('can:view,purchaseOrder')->name('refreshDiscounts');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-report', [PurchaseOrderController::class, 'purchaseOrderReport'])->middleware('can:view,purchaseOrder')->name('purchaseOrderReport');
        Route::get('purchase-orders/{purchaseOrder}/material-receiving-report', [PurchaseOrderController::class, 'materialReceivingReport'])->middleware('can:view,purchaseOrder')->name('materialReceivingReport');
        Route::get('purchase-orders/{purchaseOrder}/material-receiving-report/print', [PurchaseOrderController::class, 'printMaterialReceivingReport'])->middleware('can:view,purchaseOrder')->name('printMaterialReceivingReport');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-print', [PurchaseOrderController::class, 'purchaseOrderPrint'])->middleware('can:view,purchaseOrder')->name('purchaseOrderPrint');

        Route::get('purchase-orders/{purchaseOrder}/set/due-date', [PurchaseOrderController::class, 'setDueDate'])->middleware('can:update,purchaseOrder')->name('setDueDate');
        Route::get('purchase-orders/cancel/{purchaseOrder}', [PurchaseOrderController::class, 'cancel'])->middleware('can:update,purchaseOrder')->name('cancel');
        Route::get('purchase-orders/{purchaseOrder}/add/description', [PurchaseOrderController::class, 'addDescription'])->middleware('can:update,purchaseOrder')->name('addDescription');

        Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->middleware('can:create,' . PurchaseOrder::class)->name('store');
        Route::post('purchase-orders/in-progress/{purchaseOrder}', [PurchaseOrderController::class, 'inProgress'])->middleware('can:setToInProgress,purchaseOrder')->name('inProgress');
        Route::post('purchase-orders/{purchaseOrder}/apply-sales-discount', [PurchaseOrderController::class, 'applySalesDiscount'])->middleware('can:update,purchaseOrder')->name('applySalesDiscount');

        Route::put('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->middleware('can:update,purchaseOrder')->name('update');
        Route::put('purchase-orders/{purchaseOrder}/set', [PurchaseOrderController::class, 'storeDueDate'])->middleware('can:update,purchaseOrder')->name('storeDueDate');
        Route::put('purchase-orders/{purchaseOrder}/description', [PurchaseOrderController::class, 'storeDescription'])->middleware('can:update,purchaseOrder')->name('storeDescription');

        Route::delete('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'destroy'])->middleware('can:forceDelete,purchaseOrder')->name('destroy');
    });

    /**
     * Routes for purchase order items.
     *
     * @return route
     */
    Route::name('purchaseOrderItems.')->group(function () {
        Route::get('purchase-order-items-summary', [PurchaseOrderItemController::class, 'index'])->name('index');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}', [PurchaseOrderItemController::class, 'show'])->middleware('can:view,purchaseOrderItem')->name('show');
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'comment'])->middleware('can:update,purchaseOrderItem')->name('comment');

        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'store'])->middleware('can:create,' . PurchaseOrderItem::class)->name('store');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/addToInventory', [PurchaseOrderItemController::class, 'addToInventory'])->middleware('can:update,purchaseOrderItem')->name('addToInventory');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/comment', [PurchaseOrderItemController::class, 'commentStore'])->middleware('can:update,purchaseOrderItem')->name('commentStore');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/completed', [PurchaseOrderItemController::class, 'completed'])->middleware('can:update,purchaseOrderItem')->name('completed');
        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items/{purchaseOrderItem}/pending', [PurchaseOrderItemController::class, 'pending'])->middleware('can:update,purchaseOrderItem')->name('pending');
    });

    /**
     * Routes for material receiving reports.
     */
    Route::name('materialReceivingReports.')->prefix('material-receiving-reports')->group(function () {
        Route::get('', [MaterialReceivingReportController::class, 'index'])->name('index');
        Route::get('print', [MaterialReceivingReportController::class, 'generateExcel'])->name('generateExcel');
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
        Route::get('packages', [PackageController::class, 'index'])->middleware('can:viewAny,' . Package::class)->name('index');
        Route::get('packages/create', [PackageController::class, 'create'])->middleware('can:create,' . Package::class)->name('create');
        Route::get('packages/edit/{package}', [PackageController::class, 'edit'])->middleware('can:update,package')->name('edit');
        Route::get('packages/{package}', [PackageController::class, 'show'])->middleware('can:view,package')->name('show');

        Route::post('packages', [PackageController::class, 'store'])->middleware('can:create,' . Package::class)->name('store');

        Route::put('packages/{package}', [PackageController::class, 'update'])->middleware('can:update,package')->name('update');

        Route::delete('packages/{package}', [PackageController::class, 'destroy'])->middleware('can:forceDelete,package')->name('destroy');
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
        Route::get('cart/{cart}/checkout', [CartController::class, 'checkout'])->middleware('can:create,' . Cart::class)->name('checkout');
        Route::post('cart/{cart}/charge', [CartController::class, 'charge'])->middleware('can:create,' . Cart::class)->name('charge');
        Route::get('cart/{cart}/details', [CartController::class, 'details'])->middleware('can:view,cart')->name('details');
        Route::get('cart/{cart}/print-receipt', [CartController::class, 'printCartReceipt'])->middleware('can:view,cart')->name('printCartReceipt');
        Route::get('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustment'])->middleware('can:update,cart')->name('adjustment');
        Route::get('cart/{cart}/salesInvoiceNumber/add', [CartController::class, 'addSalesInvoice'])->middleware('can:update,cart')->name('addSalesInvoice');
        Route::get('cart/{cart}/driver/add', [CartController::class, 'addDriver'])->middleware('can:update,cart')->name('addDriver');
        Route::get('cart/{cart}/collection-transactions/{collectionTransaction}/set-due-date', [CartController::class, 'setDueDate'])->middleware('can:update,cart')->name('setDueDate');
        Route::put('cart/{cart}/collection-transactions/{collectionTransaction}/set-due-date', [CartController::class, 'storeDueDate'])->middleware('can:update,cart')->name('storeDueDate');
        Route::post('cart/{cart}/cartItem/{cartItem}/adjustment', [CartController::class, 'adjustmentCartItem'])->middleware('can:update,cart')->name('adjustmentCartItem');
        Route::get('cart/{cart}/deliveryReceiptNumber/add', [CartController::class, 'addDeliveryReceiptNumber'])->middleware('can:update,cart')->name('addDeliveryReceiptNumber');
        Route::get('cart/{cart}/salesman/attach', [CartController::class, 'attachSalesman'])->middleware('can:update,cart')->name('attachSalesman');
        Route::get('cart/{cart}/receipt-date/set', [CartController::class, 'setReceiptDate'])->middleware('can:update,cart')->name('setReceiptDate');
        Route::get('cart/{cart}/purchaseOrderNumber/add', [CartController::class, 'addPurchaseOrderNumber'])->middleware('can:update,cart')->name('addPurchaseOrderNumber');
        Route::get('cart/{cart}/shipTo/add', [CartController::class, 'addShipTo'])->name('addShipTo');
        Route::get('cart/{cart}/remarks/add', [CartController::class, 'addRemarks'])->middleware('can:update,cart')->name('addRemarks');
        Route::get('cart/{cart}/generate-receipt', [CartController::class, 'generateCartReceipt'])->middleware('can:view,cart')->name('generateReceipt');
        Route::get('cart/{cart}/expiration-date/set', [CartController::class, 'setExpiration'])->middleware('can:update,cart')->name('setExpiration');
        Route::get('cart/{cart}/refund-print', [CartController::class, 'printRefundItems'])->middleware('can:update,cart')->name('printRefundItems');

        Route::get('cart/{cart}/salesman/detach', [CartController::class, 'detachSalesman'])->middleware('can:update,cart')->name('detachSalesman');

        Route::get('cart/{cart}/void-cart', [CartController::class, 'voidCart'])->middleware('can:voidCart,cart')->name('voidCart');

        Route::put('cart/{cart}/salesInvoiceNumber', [CartController::class, 'storeSalesInvoice'])->middleware('can:update,cart')->name('storeSalesInvoice');
        Route::put('cart/{cart}/driver', [CartController::class, 'storeDriver'])->middleware('can:update,cart')->name('storeDriver');
        Route::put('cart/{cart}/deliveryReceiptNumber', [CartController::class, 'storeDeliveryReceiptNumber'])->middleware('can:update,cart')->name('storeDeliveryReceiptNumber');
        Route::put('cart/{cart}/salesman', [CartController::class, 'storeSalesman'])->middleware('can:update,cart')->name('storeSalesman');
        Route::put('cart/{cart}/receipt-date/set', [CartController::class, 'storeReceiptDate'])->middleware('can:update,cart')->name('storeReceiptDate');
        Route::put('cart/{cart}/purchaseOrderNumber', [CartController::class, 'storePurchaseOrderNumber'])->middleware('can:update,cart')->name('storePurchaseOrderNumber');
        Route::put('cart/{cart}/shipTo', [CartController::class, 'storeShipTo'])->name('storeShipTo');
        Route::put('cart/{cart}/remarks', [CartController::class, 'storeRemarks'])->middleware('can:update,cart')->name('storeRemarks');
        Route::put('cart/{cart}/expiration-date', [CartController::class, 'setExpirationStore'])->middleware('can:update,cart')->name('setExpirationStore');
        Route::delete('cart/{cart}', [CartController::class, 'removeDraftCart'])->middleware('can:forceDelete,cart')->name('removeDraftCart');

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
        Route::get('expenses/accountTitles', [ExpenseController::class, 'accountTitles'])->name('accountTitles');
        Route::get('expenses/assets', [ExpenseController::class, 'assets'])->name('assets');
        Route::get('expenses/create/{payable?}', [ExpenseController::class, 'create'])->middleware('can:create,' . Expense::class)->name('create');
        Route::get('expenses/suppliers', [ExpenseController::class, 'suppliers'])->name('suppliers');
        Route::get('expenses/edit/{expense}', [ExpenseController::class, 'edit'])->middleware('can:update,expense')->name('edit');
        Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->middleware('can:view,expense')->name('show');
        Route::get('expenses/{expense}/mark-as-paid', [ExpenseController::class, 'markAsPaid'])->middleware('can:update,expense')->name('markAsPaid');

        Route::get('expenses/details/{expenseCategory}/{date?}', [ExpenseController::class, 'details'])->middleware('can:viewAny,' . Expense::class)->name('details');

        Route::post('expenses', [ExpenseController::class, 'store'])->middleware('can:create,' . Expense::class)->name('store');
        Route::post('expenses/{expense}/save-expense-distribution', [ExpenseController::class, 'saveExpenseDistribution'])->name('saveExpenseDistribution');
        Route::get('expenses/{expense}/submit', [ExpenseController::class, 'submit'])->middleware('can:update,expense')->name('submit');

        Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->middleware('can:update,expense')->name('update');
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
        Route::get('users/suspended-user-accounts', [UserController::class, 'suspendedUsers'])->name('suspendedUsers');
        Route::get('users/{user}', [UserController::class, 'show'])->middleware('can:view,user')->name('show');
        Route::get('users/{user}/role/attach', [UserController::class, 'attachRoleForm'])->middleware('can:attachRole,user')->name('attachRoleForm');
        Route::get('users/{user}/notification/attach', [UserController::class, 'attachReceiveNotificationForm'])->middleware('can:edit,user')->name('attachReceiveNotificationForm');

        Route::post('users/{user}/role', [UserController::class, 'attachRoleStore'])->middleware('can:attachRole,user')->name('attachRoleStore');
        Route::post('users/{user}/notification', [UserController::class, 'attachReceiveNotificationStore'])->middleware('can:edit,user')->name('attachReceiveNotificationStore');
        Route::post('users/{user}/user-device/{userDevice}/logout', [UserController::class, 'logoutUserDevice'])->middleware('can:logoutUserDevice,user')->name('logoutUserDevice');

        Route::delete('users/{user}', [UserController::class, 'destroy'])->middleware('can:delete,user')->name('destroy');
        Route::delete('users/{user}/roles/{role}/detach', [UserController::class, 'detachRole'])->middleware('can:edit,user')->name('detachRole');
        Route::delete('users/{user}/notifications/{receiveNotification}', [UserController::class, 'detachReceiveNotification'])->middleware('can:edit,user')->name('detachReceiveNotification');
    });

    /**
     * Routes for reports
     *
     * @return route
     */
    Route::name('reports.')->group(function () {
        Route::get('reports/summary-report', [SummaryReportController::class, 'summaryReport'])->middleware('can:viewReports,' . Cart::class)->name('summaryReport');
        Route::get('reports/sales-summary', [ReportController::class, 'salesSummary'])->middleware('can:viewReports,' . Cart::class)->name('salesSummary');
        Route::get('reports/payments', [ReportController::class, 'payments'])->name('payments');
        Route::get('reports/payment-details/export', [ReportController::class, 'exportCustomerPaymentDeductions'])->name('exportCustomerPaymentDeductions');
        Route::get('reports/payment-details/{payment}', [ReportController::class, 'paymentDetails'])->name('paymentDetails');
        Route::get('reports/payment-deductions/export', [ReportController::class, 'exportPaymentDeductions'])->name('exportPaymentDeductions');
        Route::get('reports/sales-by-label', [ReportController::class, 'salesByLabel'])->middleware('can:viewReports,' . Cart::class)->name('salesByLabel');
        Route::get('reports/sales-by-label/{label}/sales-by-label-details', [ReportController::class, 'salesByLabelDetails'])->middleware('can:viewReports,' . Cart::class)->name('salesByLabelDetails');
        Route::get('reports/sales-by-item', [ReportController::class, 'salesByItem'])->middleware('can:viewReports,' . Cart::class)->name('salesByItem');
        Route::get('reports/item-ranking', [ReportController::class, 'itemRanking'])->name('itemRanking');
        Route::get('reports/supplier-item-sales', [ReportController::class, 'supplierItemSales'])->name('supplierItemSales');
        Route::get('reports/cart/{cart}/receipt-detail', [ReportController::class, 'receiptDetail'])->name('receiptDetail');
        Route::get('reports/cart/{cart}/split-receipt', [ReportController::class, 'splitReceipt'])->middleware('can:viewReport,cart')->name('splitReceipt');
        Route::get('reports/new-receipt-detail', [ReportController::class, 'newReceiptDetail'])->middleware('can:viewReport,cart')->name('newReceiptDetail');
        Route::get('reports/sales-by-employee', [ReportController::class, 'salesByEmployee'])->middleware('can:viewReports,' . Cart::class)->name('salesByEmployee');
        Route::get('reports/sales-by-customer-category', [ReportController::class, 'salesByCustomerCategory'])->middleware('can:viewReports,' . Cart::class)->name('salesByCustomerCategory');
        Route::get('reports/sales-by-principal', [ReportController::class, 'salesByPrincipal'])->middleware('can:viewReports,' . Cart::class)->name('salesByPrincipal');
        Route::get('reports/sales-by-principal/{supplier}/show', [ReportController::class, 'salesByPrincipalShow'])->middleware('can:viewReports,' . Cart::class)->name('salesByPrincipalShow');
        Route::get('reports/receivables/payment-type/{paymentType}', [ReportController::class, 'receivables'])->middleware('can:viewReports,' . Cart::class)->name('receivables');
        Route::get('reports/receivables/{cart}/receivable-detail', [ReportController::class, 'receivableDetail'])->middleware('can:viewReports,' . Cart::class)->name('receivableDetail');
        Route::get('reports/receivables/{cart}/collect', [ReportController::class, 'collectReceivableForm'])->middleware('can:viewReports,' . Cart::class)->name('collectReceivableForm');
        Route::get('reports/discounts', [ReportController::class, 'discount'])->middleware('can:viewReports,' . Cart::class)->name('discounts');
        Route::get('reports/taxes', [ReportController::class, 'taxes'])->middleware('can:viewReports,' . Cart::class)->name('taxes');
        Route::get('reports/expenses', [ReportController::class, 'expenses'])->middleware('can:viewExpensesReport,' . Cart::class)->name('expenses');
        Route::get('reports/refunds', [ReportController::class, 'refunds'])->middleware('can:viewReports,' . Cart::class)->name('refunds');
        Route::get('reports/bad-orders', [ReportController::class, 'badOrders'])->middleware('can:viewReports,' . Cart::class)->name('badOrders');
        Route::get('reports/bad-orders/{badOrder}', [ReportController::class, 'badOrderShow'])->middleware('can:viewReports,' . Cart::class)->name('badOrderShow');
        Route::get('reports/bad-order-items', [ReportController::class, 'badOrderItems'])->middleware('can:viewReports,' . Cart::class)->name('badOrderItems');
        Route::get('reports/refunds/{refund}', [ReportController::class, 'refundShow'])->middleware('can:viewReports,' . Cart::class)->name('refundShow');
        Route::get('reports/sales-by-salesperson', [ReportController::class, 'salesBySalesperson'])->middleware('can:viewReports,' . Cart::class)->name('salesBySalesperson');
        Route::get('reports/trucking-sales', [ReportController::class, 'truckingSales'])->middleware('can:viewTruckingsReport,' . Cart::class)->name('truckingSales');
        Route::get('reports/trucking-sales/{trucking}', [ReportController::class, 'truckingSalesDetails'])->middleware('can:viewTruckingsReport,' . Cart::class)->name('truckingSalesDetails');
        Route::get('reports/sales-by-salesperson/{salesperson}', [ReportController::class, 'salesBySalespersonDetails'])->middleware('can:viewReports,' . Cart::class)->name('salesBySalespersonDetails');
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
        Route::get('reports/customers-report', [ReportController::class, 'customersReport'])->middleware('can:export,' . Cart::class)->name('customersReport');
        Route::get('reports/customers-report/export', [ReportController::class, 'exportCustomersReport'])->middleware('can:export,' . Cart::class)->name('exportCustomersReport');
        Route::get('reports/sales-per-item/export', [ReportController::class, 'exportSalesPerItem'])->middleware('can:export,' . Cart::class)->name('exportSalesPerItem');
        Route::get('reports/bad-order-item/export', [ReportController::class, 'exportBadOrderItems'])->middleware('can:export,' . Cart::class)->name('exportBadOrderItems');
        Route::get('reports/customers-report/{customer}', [ReportController::class, 'customerReportDetails'])->middleware('can:viewReports,' . Cart::class)->name('customerReportDetails');
        Route::get('reports/customers-report/{customer}/export', [ReportController::class, 'exportCustomersReportDetails'])->middleware('can:export,' . Cart::class)->name('exportCustomersReportDetails');
        Route::get('reports/refund/export', [ReportController::class, 'exportRefund'])->middleware('can:export,' . Cart::class)->name('exportRefund');
        Route::get('reports/trucking-sales/{trucking}/export', [ReportController::class, 'exportTruckingSalesDetails'])->middleware('can:viewTruckingsReport,' . Cart::class)->name('exportTruckingSalesDetails');
    });

    /**
     * Routes for warehouses.
     *
     * @return route
     */
    Route::name('warehouses.')->group(function () {
        Route::get('warehouses', [WarehouseController::class, 'index'])->middleware('can:viewAny,' . Warehouse::class)->name('index');
        Route::get('warehouses/{warehouse}', [WarehouseController::class, 'show'])->middleware('can:view,warehouse')->name('show');

        Route::delete('warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->middleware('can:forceDelete,warehouse')->name('destroy');
    });

    Route::name('debts.')->group(function () {
        Route::get('debts', [DebtController::class, 'index'])->middleware('can:viewAny,' . Debt::class)->name('index');
        Route::get('debts/items', [DebtController::class, 'items'])->middleware('can:viewAny,' . Debt::class)->name('items');
        Route::get('debts/customers', [DebtController::class, 'customers'])->middleware('can:viewAny,' . Debt::class)->name('customers');
        Route::get('debts/{debt}', [DebtController::class, 'show'])->middleware('can:view,debt')->name('show');
    });

    Route::name('payments.')->group(function () {
        Route::get('payments/collections/{collection}/collection-transactions/{collectionTransaction}/create', [PaymentController::class, 'create'])->middleware('can:create,' . Payment::class)->name('create');
        Route::get('payments/collections/{collection}/collection-transactions/{collectionTransaction}/repayment', [PaymentController::class, 'repayment'])->name('repayment');
        Route::get('payments/collections/{collection}/collection-transactions/{collectionTransaction}/penalty-payment', [PaymentController::class, 'penaltyPayment'])->name('penaltyPayment');
        Route::get('collections/customers/{customer}/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->middleware('can:view,payment')->name('receipt');
        Route::get('payments/customers/{customer}/transaction', [PaymentController::class, 'transactions'])->middleware('can:view,payment')->name('transaction');
        Route::post('collections/{collection}/collection-transactions/{collectionTransaction}/payment', [PaymentController::class, 'store'])->middleware('can:create,' . Payment::class)->name('store');
    });

    Route::name('expiredInventories.')->group(function () {
        Route::get('expired-inventories', [ExpiredInventoryController::class, 'index'])->middleware('can:viewAny,' . ExpiredInventory::class)->name('index');
        Route::get('expired-inventories/item/{item}', [ExpiredInventoryController::class, 'item'])->middleware('can:viewAny,' . ExpiredInventory::class)->name('item');
        Route::get('expired-inventories/{expiredInventory}', [ExpiredInventoryController::class, 'show'])->middleware('can:view,expiredInventory')->name('show');
    });
    Route::name('chartOfAccounts.')->group(function () {
        Route::get('chart-of-accounts', [ChartOfAccountController::class, 'index'])->middleware('can:viewAny,' . ChartOfAccount::class)->name('index');
        Route::get('chart-of-accounts/overview', [ChartOfAccountController::class, 'overview'])->name('overview');
        Route::get('chart-of-accounts/tree-view', [ChartOfAccountController::class, 'treeView'])->middleware('can:viewAny,' . ChartOfAccount::class)->name('treeView');
        Route::get('chart-of-accounts/childless', [ChartOfAccountController::class, 'childlessChartOfAccounts'])->name('childlessChartOfAccounts');
        Route::get('chart-of-accounts/parent-chart-of-accounts', [ChartOfAccountController::class, 'parentChartOfAccounts'])->name('parentChartOfAccounts');
        Route::get('chart-of-accounts/create', [ChartOfAccountController::class, 'create'])->middleware('can:create,' . ChartOfAccount::class)->name('create');
        Route::get('chart-of-accounts/edit/{chartOfAccount}', [ChartOfAccountController::class, 'edit'])->middleware('can:update,chartOfAccount')->name('edit');
        Route::get('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'show'])->middleware('can:view,chartOfAccount')->name('show');
        Route::get('chart-of-accounts/{chartOfAccount}/account-title/create', [ChartOfAccountController::class, 'accountTitleCreate'])->middleware('can:create,' . ChartOfAccount::class)->name('accountTitleCreate');
        Route::get('chart-of-accounts/{chartOfAccount}/account-title/edit/{accountTitle}', [ChartOfAccountController::class, 'accountTitleEdit'])->middleware('can:update,chartOfAccount')->name('accountTitleEdit');

        Route::post('chart-of-accounts', [ChartOfAccountController::class, 'store'])->middleware('can:create,' . ChartOfAccount::class)->name('store');
        Route::post('chart-of-accounts/{chartOfAccount}/account-title', [ChartOfAccountController::class, 'accountTitleStore'])->middleware('can:create,' . ChartOfAccount::class)->name('accountTitleStore');

        Route::put('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'update'])->middleware('can:update,chartOfAccount')->name('update');
        Route::put('chart-of-accounts/{chartOfAccount}/account-title/{accountTitle}', [ChartOfAccountController::class, 'accountTitleUpdate'])->middleware('can:update,chartOfAccount')->name('accountTitleUpdate');

        Route::delete('chart-of-accounts/{chartOfAccount}', [ChartOfAccountController::class, 'destroy'])->middleware('can:delete,chartOfAccount')->name('destroy');
        Route::delete('chart-of-accounts/{chartOfAccount}/account-title/{accountTitle}', [ChartOfAccountController::class, 'deleteAccountTitle'])->middleware('can:delete,chartOfAccount')->name('deleteAccountTitle');
    });

    Route::name('truckingItems.')->group(function () {
        Route::get('truckings/{trucking}/items', [TruckingItemController::class, 'items'])->name('items');
    });

    Route::name('inventoryAdjustments.')->group(function () {
        Route::get('inventory-adjustments', [InventoryAdjustmentController::class, 'index'])->middleware('can:viewAny,' . InventoryAdjustment::class)->name('index');
        Route::get('inventory-adjustments/export', [InventoryAdjustmentController::class, 'export'])->middleware('can:viewAny,' . InventoryAdjustment::class)->name('export');
        Route::get('inventory-adjustments/{inventoryAdjustment}', [InventoryAdjustmentController::class, 'show'])->middleware('can:view,inventoryAdjustment')->name('show');
    });

    Route::name('receiptEntries.')->group(function () {
        Route::get('receipt-entries', [ReceiptEntryController::class, 'index'])->middleware('can:viewAny,' . ReceiptEntry::class)->name('index');
        Route::get('receipt-entries/warehouses', [ReceiptEntryController::class, 'warehouses'])->name('warehouses');
        Route::get('receipt-entries/{purchaseOrder}/complete-purchase-order', [ReceiptEntryController::class, 'completePurchaseOrder'])->middleware('can:update,purchaseOrder')->name('completePurchaseOrder');
        Route::get('receipt-entries/suppliers/{supplier}/purchase-orders', [ReceiptEntryController::class, 'supplierPurchaseOrder'])->middleware('can:viewAny,' . ReceiptEntry::class)->name('supplierPurchaseOrder');
        Route::get('receipt-entries/purchase-orders/{purchaseOrder}/receipt-entry', [ReceiptEntryController::class, 'receiptEntry'])->middleware('can:create,' . ReceiptEntry::class)->name('receiptEntry');
        Route::get('receipt-entries/{receiptEntry}/inventory/create', [ReceiptEntryController::class, 'inventory'])->middleware('can:create,' . ReceiptEntry::class)->name('inventory');
        Route::get('receipt-entries/purchase-orders/{purchaseOrder}/receipt-entry/add/item', [ReceiptEntryController::class, 'receiptEntryAddItem'])->middleware('can:create,' . PurchaseOrder::class)->name('receiptEntryAddItem');
    });

    Route::name('supplierDiscounts.')->group(function () {
        Route::get('suppliers/{supplier}/supplier-discounts', [SupplierDiscountController::class, 'index'])->middleware('can:viewAny,' . SupplierDiscount::class)->name('index');
        Route::get('suppliers/{supplier}/supplier-discounts/create', [SupplierDiscountController::class, 'create'])->middleware('can:create,' . SupplierDiscount::class)->name('create');
        Route::get('suppliers/{supplier}/supplier-discounts/edit/{supplierDiscount}', [SupplierDiscountController::class, 'edit'])->middleware('can:update,supplierDiscount')->name('edit');
        Route::get('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'show'])->middleware('can:view,supplierDiscount')->name('show');

        Route::post('suppliers/{supplier}/supplier-discounts', [SupplierDiscountController::class, 'store'])->middleware('can:create,' . SupplierDiscount::class)->name('store');

        Route::put('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'update'])->middleware('can:update,supplierDiscount')->name('update');

        Route::delete('suppliers/{supplier}/supplier-discounts/{supplierDiscount}', [SupplierDiscountController::class, 'destroy'])->middleware('can:delete,supplierDiscount')->name('destroy');
    });

    Route::name('areas.')->group(function () {
        Route::get('areas', [AreaController::class, 'index'])->name('index');
        Route::get('areas/{area}', [AreaController::class, 'show'])->name('show');
    });

    Route::name('salespersonTargetSales.')->group(function () {
        Route::get('salesperson-target-sales', [SalespersonTargetSaleController::class, 'index'])->name('index');
        Route::get('salesperson-target-sales/salespersons', [SalespersonTargetSaleController::class, 'salespersons'])->name('salespersons');
        Route::get('salesperson-target-sales/{salespersonTargetSale}', [SalespersonTargetSaleController::class, 'show'])->name('show');
    });

    /**
     * Routes for receipt number logs
     *
     * @return route
     */
    Route::name('receiptNumberLogs.')->group(function () {
        Route::get('receipt-number-logs', [ReceiptNumberLogController::class, 'index'])->name('index');
    });

    /**
     * Routes for manager codes
     *
     * @return route
     */
    Route::name('managerCodes.')->group(function () {
        Route::get('manager-codes', [ManagerCodeController::class, 'index'])->name('index');
        Route::get('manager-codes/{managerCode}', [ManagerCodeController::class, 'show'])->name('show');
    });

    Route::name('salespersons.')->group(function () {
        Route::get('salespersons', [SalespersonController::class, 'index'])->name('index');
        Route::get('salespersons-customer-categories', [SalespersonController::class, 'salespersonCustomerCategories'])->name('salespersonCustomerCategories');
        Route::get('salespersons/items', [SalespersonController::class, 'items'])->name('items');
        Route::get('salespersons/customer-categories', [SalespersonController::class, 'customerCategories'])->name('customerCategories');
        Route::get('salespersons/filter-by-customer-categories', [SalespersonController::class, 'filterByCustomerCategories'])->name('filterByCustomerCategories');
        Route::get('salespersons/suppliers', [SalespersonController::class, 'suppliers'])->name('suppliers');
        Route::get('salespersons/{salesperson}', [SalespersonController::class, 'show'])->name('show');
        Route::get('salespersons/{salesperson}/other-salespersons', [SalespersonController::class, 'otherSalespersons'])->name('otherSalespersons');
        Route::get('salespersons/{salesperson}/dashboard', [SalespersonController::class, 'dashboard'])->name('dashboard');
        Route::get('salespersons/{salesperson}/all-items', [SalespersonController::class, 'viewAllItems'])->name('viewAllItems');
        Route::get('salespersons/{salesperson}/customers', [SalespersonController::class, 'customers'])->name('customers');
        Route::get('salespersons/{salesperson}/sales', [SalespersonController::class, 'sales'])->name('sales');
        Route::get('salespersons/{salesperson}/receivables', [SalespersonController::class, 'receivables'])->name('receivables');
        Route::get('salespersons/{salesperson}/collections', [SalespersonController::class, 'collections'])->name('collections');
        Route::get('salespersons/{salesperson}/salesperson-items', [SalespersonController::class, 'salespersonItems'])->name('salespersonItems');
        Route::get('salespersons/{salesperson}/performance', [SalespersonController::class, 'performance'])->name('performance');
        Route::get('salespersons/{salesperson}/items-sales-comparison', [SalespersonController::class, 'itemsSalesComparison'])->name('itemsSalesComparison');
        Route::get('salespersons/{salesperson}/customers-sales-comparison', [SalespersonController::class, 'customersSalesComparison'])->name('customersSalesComparison');
        Route::get('salespersons/{salesperson}/item-placement', [SalespersonController::class, 'itemPlacement'])->name('itemPlacement');
        Route::get('salespersons/{salesperson}/commissions', [SalespersonController::class, 'commissions'])->name('commissions');
        Route::get('salespersons/{salesperson}/settings', [SalespersonController::class, 'settings'])->name('settings');
        Route::get('salespersons/{salesperson}/receivables/salespersonReceivablesExport', [SalespersonController::class, 'salespersonReceivablesExport'])->name('salespersonReceivablesExport');
        Route::get('salespersons/{salesperson}/items/{item}/total-customers-placement', [SalespersonController::class, 'totalCustomersPlacement'])->name('totalCustomersPlacement');
    });

    Route::name('bookings.')->group(function () {
        Route::get('bookings', [BookingController::class, 'index'])->middleware('can:viewAny,' . Booking::class)->name('index');
        Route::get('bookings/create', [BookingController::class, 'create'])->middleware('can:create,' . Booking::class)->name('create');
        Route::get('bookings/customers', [BookingController::class, 'customers'])->middleware('can:create,' . Booking::class)->name('customers');
        Route::get('bookings/salesmen', [BookingController::class, 'salesmen'])->middleware('can:create,' . Booking::class)->name('salesmen');
        Route::get('bookings/salespersons', [BookingController::class, 'salespersons'])->middleware('can:create,' . Booking::class)->name('salespersons');
        Route::get('bookings/item-variants', [BookingController::class, 'itemVariants'])->middleware('can:create,' . Booking::class)->name('itemVariants');
        Route::get('bookings/edit/{booking}', [BookingController::class, 'edit'])->middleware('can:update,booking')->name('edit');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->middleware('can:view,booking')->name('show');
        Route::get('bookings/{booking}/booking-comparison', [BookingController::class, 'booking'])->middleware('can:view,booking')->name('booking');
        Route::get('bookings/{booking}/booking-cart-comparison', [BookingController::class, 'bookingCartComparison'])->middleware('can:view,booking')->name('bookingCartComparison');
        Route::get('bookings/{booking}/booking-report', [BookingController::class, 'bookingReport'])->middleware('can:view,booking')->name('bookingReport');
        Route::get('bookings/{booking}/print', [BookingController::class, 'print'])->middleware('can:view,booking')->name('print');
        Route::get('bookings/{booking}/checkout', [BookingController::class, 'checkout'])->middleware('can:checkout,booking')->name('checkout');
        Route::get('bookings/{booking}/categories', [BookingController::class, 'categories'])->middleware('can:create,' . Booking::class)->name('categories');
        Route::get('bookings/{booking}/items', [BookingController::class, 'items'])->middleware('can:create,' . Booking::class)->name('items');
        Route::get('bookings/{booking}/suppliers', [BookingController::class, 'suppliers'])->middleware('can:create,' . Booking::class)->name('suppliers');
        Route::get('bookings/{booking}/convert/quotation-to-booking', [BookingController::class, 'quotationToBooking'])->middleware('can:create,' . Booking::class)->name('quotationToBooking');

        Route::post('bookings', [BookingController::class, 'store'])->middleware('can:create,' . Booking::class)->name('store');

        Route::put('bookings/{booking}', [BookingController::class, 'update'])->middleware('can:update,booking')->name('update');
        Route::put('bookings/{booking}/remove-trucking', [BookingController::class, 'removeTrucking'])->name('removeTrucking');

        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->middleware('can:delete,booking')->name('destroy');
    });

    Route::name('bookingItems.')->group(function () {
        Route::get('bookings/{booking}/booking-items/create', [BookingItemController::class, 'create'])->middleware('can:create,' . BookingItem::class)->name('create');
        Route::get('bookings/{booking}/booking-items/edit/{bookingItem}', [BookingItemController::class, 'edit'])->middleware('can:update,bookingItem')->name('edit');

        Route::post('bookings/{booking}/booking-items', [BookingItemController::class, 'store'])->middleware('can:create,' . BookingItem::class)->name('store');

        Route::put('bookings/{booking}/booking-items/{bookingItem}', [BookingItemController::class, 'update'])->middleware('can:update,bookingItem')->name('update');

        Route::delete('bookings/{booking}/booking-items/{bookingItem}', [BookingItemController::class, 'destroy'])->middleware('can:delete,bookingItem')->name('destroy');
    });

    Route::name('inventoryCountDiscrepancies.')->group(function () {
        Route::get('inventory-count-discrepancies', [InventoryCountDiscrepancyController::class, 'index'])->middleware('can:viewAny,' . InventoryCountDiscrepancy::class)->name('index');
        Route::get('inventory-count-discrepancies/export', [InventoryCountDiscrepancyController::class, 'export'])->middleware('can:viewAny,' . InventoryCountDiscrepancy::class)->name('export');
        Route::get('inventory-count-discrepancies/create', [InventoryCountDiscrepancyController::class, 'create'])->middleware('can:create,' . InventoryCountDiscrepancy::class)->name('create');
        Route::get('inventory-count-discrepancies/items', [InventoryCountDiscrepancyController::class, 'items'])->middleware('can:viewAny,' . InventoryCountDiscrepancy::class)->name('items');
        Route::get(
            'inventory-count-discrepancies/{inventoryCountDiscrepancy}/update-purchase-price',
            [InventoryCountDiscrepancyController::class, 'inventoryPurchasePrice']
        )->middleware('can:update,inventoryCountDiscrepancy')->name('inventoryPurchasePrice');

        Route::put(
            'inventory-count-discrepancies/{inventoryCountDiscrepancy}',
            [InventoryCountDiscrepancyController::class, 'inventoryPurchasePriceStore']
        )->middleware('can:update,inventoryCountDiscrepancy')->name('inventoryPurchasePriceStore');
    });

    Route::name('batchDeliveries.')->group(function () {
        Route::get('deliveries/batch-deliveries', [BatchDeliveryController::class, 'index'])->middleware('can:viewAny,' . BatchDelivery::class)->name('index');
        Route::get('deliveries/batch-deliveries/create', [BatchDeliveryController::class, 'create'])->middleware('can:create,' . BatchDelivery::class)->name('create');
        Route::get('deliveries/batch-deliveries/edit/{batchDelivery}', [BatchDeliveryController::class, 'edit'])->middleware('can:update,batchDelivery')->name('edit');
        Route::get('deliveries/batch-deliveries/{batchDelivery}', [BatchDeliveryController::class, 'show'])->middleware('can:view,batchDelivery')->name('show');

        Route::delete('deliveries/batch-deliveries/{batchDelivery}', [BatchDeliveryController::class, 'destroy'])->middleware('can:delete,batchDelivery')->name('destroy');
    });

    /**
     * Routes for deliveries
     *
     * @return route
     */
    Route::name('deliveries.')->group(function () {
        Route::get('deliveries', [DeliveryController::class, 'index'])->middleware('can:viewAny,' . Delivery::class)->name('index');
        Route::get('deliveries/create', [DeliveryController::class, 'create'])->middleware('can:create,' . Delivery::class)->name('create');
        Route::get('deliveries/attach-cart/{delivery}', [DeliveryController::class, 'attachCartForm'])->middleware('can:update,delivery')->name('attachCartForm');
        Route::get('deliveries/edit/{delivery}', [DeliveryController::class, 'edit'])->middleware('can:update,delivery')->name('edit');
        Route::get('deliveries/{delivery}', [DeliveryController::class, 'show'])->middleware('can:view,delivery')->name('show');

        Route::post('deliveries', [DeliveryController::class, 'store'])->middleware('can:create,' . Delivery::class)->name('store');
        Route::post('deliveries/{delivery}/attachCart', [DeliveryController::class, 'attachCart'])->middleware('can:update,delivery')->name('attachCart');

        Route::put('deliveries/{delivery}', [DeliveryController::class, 'update'])->middleware('can:update,delivery')->name('update');

        Route::delete('deliveries/{delivery}', [DeliveryController::class, 'destroy'])->middleware('can:delete,delivery')->name('destroy');
        Route::delete('deliveries/{delivery}/carts/{cart}/detach-cart', [DeliveryController::class, 'detachCart'])->middleware('can:update,delivery')->name('detachCart');
    });

    Route::get('tools/receipt-summary', [ToolController::class, 'receiptSummary'])->middleware('can:viewAny,' . Cart::class)->name('tools.receiptSummary');

    Route::name('adjustments.')->group(function () {
        Route::get('adjustments', [AdjustmentController::class, 'index'])->middleware('can:viewAny,' . Adjustment::class)->name('index');
        Route::get('customers/{customer}/carts/{cart}/adjustments/create', [AdjustmentController::class, 'create'])->middleware('can:create,' . Adjustment::class)->name('create');
        Route::get('adjustments/{adjustment}', [AdjustmentController::class, 'show'])->middleware('can:view,adjustment')->name('show');

        Route::post('customers/{customer}/adjustments', [AdjustmentController::class, 'store'])->middleware('can:create,' . Adjustment::class)->name('store');

        Route::delete('adjustments/{adjustment}', [AdjustmentController::class, 'destroy'])->middleware('can:delete,adjustment')->name('destroy');
    });

    Route::name('adjustmentRequests.')->group(function () {
        Route::get('adjustments/{adjustment}/adjustment-requests/create', [AdjustmentRequestController::class, 'create'])->middleware('can:create,' . AdjustmentRequest::class)->name('create');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/items', [AdjustmentRequestController::class, 'getItems'])->middleware('can:create,' . AdjustmentRequest::class)->name('items');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/transaction-item-is-available', [AdjustmentRequestController::class, 'transactionItemIsAvailable'])->middleware('can:create,' . AdjustmentRequest::class)->name('transactionItemIsAvailable');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/receipt', [AdjustmentRequestController::class, 'receipt'])->middleware('can:view,adjustmentRequest')->name('receipt');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'show'])->middleware('can:view,adjustmentRequest')->name('show');

        Route::post('adjustments/{adjustment}/adjustment-requests', [AdjustmentRequestController::class, 'store'])->middleware('can:create,' . AdjustmentRequest::class)->name('store');

        Route::put('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'completeAdjustmentRequest'])->middleware('can:update,adjustmentRequest')->name('completeAdjustmentRequest');

        Route::delete('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}', [AdjustmentRequestController::class, 'destroy'])->middleware('can:delete,adjustmentRequest')->name('destroy');
    });

    Route::name('adjustmentRequestItems.')->group(function () {
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/create', [AdjustmentRequestItemController::class, 'create'])->middleware('can:create,' . AdjustmentRequestItem::class)->name('create');
        Route::get('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/{adjustmentRequestItem}', [AdjustmentRequestItemController::class, 'show'])->middleware('can:view,adjustmentRequestItem')->name('show');

        Route::delete('adjustments/{adjustment}/adjustment-requests/{adjustmentRequest}/adjustment-request-items/{adjustmentRequestItem}', [AdjustmentRequestItemController::class, 'destroy'])->middleware('can:delete,adjustmentRequestItem')->name('destroy');
    });

    Route::name('deductions.')->group(function () {
        Route::get('deductions', [DeductionController::class, 'index'])->middleware('can:viewAny,' . Deduction::class)->name('index');
        Route::get('deductions/customers', [DeductionController::class, 'customers'])->name('customers');
        Route::get('deductions/deduction-types', [DeductionController::class, 'selectDeductionTypes'])->name('selectDeductionTypes');
        Route::get('deductions/create', [DeductionController::class, 'create'])->middleware('can:create,' . Deduction::class)->name('create');
        Route::get('deductions/customers/{customer}/edit/{deduction}', [DeductionController::class, 'edit'])->middleware('can:update,deduction')->name('edit');
        Route::get('deductions/customers/{customer}/details', [DeductionController::class, 'show'])->middleware('can:viewAny,' . Deduction::class)->name('show');
        Route::get('deductions/collections/{collection}/collection-transactions/{collectionTransaction}/deduction-types', [DeductionController::class, 'deductionTypes'])->name('deductionTypes');

        Route::post('deductions', [DeductionController::class, 'store'])->middleware('can:create,' . Deduction::class)->name('store');

        Route::put('deductions/{deduction}/customers/{customer}', [DeductionController::class, 'update'])->middleware('can:update,deduction')->name('update');

        Route::delete('deductions/{deduction}/customers/{customer}', [DeductionController::class, 'destroy'])->middleware('can:delete,deduction')->name('destroy');
    });

    /**
     * Routes or payables.
     *
     * @return route
     */
    Route::name('payables.')->group(function () {
        Route::get('payables', [PayableController::class, 'index'])->middleware('can:viewAny,' . Payable::class)->name('index');
        Route::get('payables/{payable}/transactions', [PayableController::class, 'transactions'])->middleware('can:view,payable')->name('transactions');
        Route::get('payables/{payable}/transactions/{payableTransaction}', [PayableController::class, 'transactionDetails'])->name('transactionDetails');
        Route::get('payables/create', [PayableController::class, 'create'])->middleware('can:create,' . Payable::class)->name('create');
        Route::get('payables/{payable}/transactions/{payableTransaction}/histories', [PayableController::class, 'histories'])->middleware('can:view,payableTransaction')->name('histories');
        Route::get('payables/payableTransaction/export', [PayableController::class, 'exportPayableTransaction'])->middleware('can:viewAny,' . PayableTransaction::class)->name('exportPayableTransaction');
        Route::get('payables/export', [PayableController::class, 'exportPayable'])->middleware('can:viewAny,' . Payable::class)->name('exportPayable');
        Route::get('payables/partners', [PayableController::class, 'getPartners'])->middleware('can:viewAny,' . Payable::class)->name('partners');
        Route::get('payables/select-partners', [PayableController::class, 'selectPartners'])->middleware('can:viewAny,' . Payable::class)->name('selectPartners');

        Route::get('payables/{payable}/transactions/{payableTransaction}/set-due-date', [PayableController::class, 'setDueDate'])->middleware('can:update,payableTransaction')->name('setDueDate');
        Route::put('payables/{payable}/transactions/{payableTransaction}/set-due-date', [PayableController::class, 'storeDueDate'])->middleware('can:update,payableTransaction')->name('storeDueDate');

        Route::get('payables/{payable}/transactions/{payableTransaction}/remarks', [PayableController::class, 'addRemarks'])->middleware('can:update,payableTransaction')->name('addRemarks');
        Route::put('payables/{payable}/transactions/{payableTransaction}/remarks', [PayableController::class, 'storeRemarks'])->middleware('can:update,payableTransaction')->name('storeRemarks');
    });

    /**
     * Route for payable transactions.
     */
    Route::name('payableTransactions.')->group(function () {
        Route::get('payable-transactions', [PayableTransactionController::class, 'index'])->middleware('can:viewAny,' . PayableTransaction::class)->name('index');
        Route::get('payables/{payable}/transactions/cancel/{payableTransaction}', [PayableTransactionController::class, 'cancel'])->middleware('can:update,payableTransaction')->name('cancel');
    });

    /**
     * Routes or disbursements.
     *
     * @return route
     */
    Route::name('disbursements.')->group(function () {
        Route::get('disbursements', [DisbursementController::class, 'index'])->name('index');
        Route::get('disbursements/create', [DisbursementController::class, 'create'])->middleware('can:create,' . Disbursement::class)->name('create');
        Route::get('disbursements/new-create', [DisbursementController::class, 'createLivewire'])->middleware('can:create,' . Disbursement::class)->name('createLivewire');
        Route::get('disbursements/export', [DisbursementController::class, 'export'])->name('export');
        Route::get('disbursements/{disbursement}', [DisbursementController::class, 'show'])->name('show');
        Route::post('disbursements/', [DisbursementController::class, 'store'])->middleware('can:create,' . Disbursement::class)->name('store');
    });

    /**
     * Routes or receipts.
     *
     * @return route
     */
    Route::name('receipts.')->group(function () {
        Route::get('receipts/index', [ReceiptController::class, 'index'])->middleware('can:viewAny,' . Receipt::class)->name('index');
        Route::get('receipts/cancelled-transactions', [ReceiptController::class, 'cancelledReceipts'])->middleware('can:viewAny,' . Receipt::class)->name('cancelledReceipts');
        Route::get('receipts/unsync', [ReceiptController::class, 'unsync'])->middleware('can:viewAny,' . Receipt::class)->name('unsync');
        Route::get('receipts/network-flow-operation-list-view', [ReceiptController::class, 'nfoListView'])->name('nfoListView');
        Route::get('receipts/network-flow-operation-board-view', [ReceiptController::class, 'nfoBoardView'])->name('nfoBoardView');
    });

    /**
     * Routes for employees
     *
     * @return route
     */
    Route::name('employees.')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index'])->middleware('can:viewAny,' . Employee::class)->name('index');
        Route::get('employees/create', [EmployeeController::class, 'create'])->middleware('can:create,' . Employee::class)->name('create');
        Route::get('employees/employee-import-form', [EmployeeController::class, 'employeeImportForm'])->middleware('can:viewAny,' . Employee::class)->name('employeeImportForm');
        Route::get('employees/{employee}/date-time-records/import-form', [EmployeeController::class, 'importForm'])->middleware('can:viewAny,' . Employee::class)->name('importForm');
        Route::get('employees/employee-shifts', [EmployeeController::class, 'employeeShifts'])->name('employeeShifts');
        Route::get('employees/edit/{employee}', [EmployeeController::class, 'edit'])->middleware('can:update,employee')->name('edit');
        Route::get('employees/{employee}/date-time-records', [EmployeeController::class, 'dateTimeRecord'])->middleware('can:viewAny,' . Employee::class)->name('dateTimeRecord');
        Route::get('employees/{employee}', [EmployeeController::class, 'show'])->middleware('can:view,employee')->name('show');
        Route::get('employees/{employee}/users/attach', [EmployeeController::class, 'attachUserForm'])->middleware('can:update,employee')->name('attachUserForm');
        Route::get('employees/{employee}/users/detach', [EmployeeController::class, 'detachUser'])->middleware('can:update,employee')->name('detachUser');
        Route::get('employees/{employee}/cash-advance-transactions/{payslip?}', [EmployeeController::class, 'getCashAdvanceTransactions'])->name('cashAdvanceTransactions');

        Route::post('employees', [EmployeeController::class, 'store'])->middleware('can:create,' . Employee::class)->name('store');
        Route::post('employees/employee-import', [EmployeeController::class, 'employeeImport'])->middleware('can:create,' . Employee::class)->name('employeeImport');
        Route::post('employees/{employee}/import', [EmployeeController::class, 'import'])->middleware('can:create,' . Employee::class)->name('import');

        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->middleware('can:update,employee')->name('update');
        Route::put('employees/{employee}/users', [EmployeeController::class, 'attachUserStore'])->middleware('can:update,employee')->name('attachUserStore');

        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->middleware('can:delete,employee')->name('destroy');
    });


    /**
     * Routes for inventory withdrawals
     *
     * @return route
     */
    Route::name('inventoryWithdrawals.')->group(function () {
        Route::get('inventory-withdrawals', [InventoryWithdrawalController::class, 'index'])->middleware('can:viewAny,' . InventoryWithdrawal::class)->name('index');
        Route::get('supplier-inventory-withdrawals/suppliers-list', [InventoryWithdrawalController::class, 'suppliersList'])->name('suppliersList');
        Route::get('inventory-withdrawals/suppliers', [InventoryWithdrawalController::class, 'suppliers'])->name('suppliers');
        Route::get('inventory-withdrawals/customers', [InventoryWithdrawalController::class, 'customers'])->name('customers');
        Route::get('supplier-inventory-withdrawals/suppliers-list/{supplier}', [InventoryWithdrawalController::class, 'supplierInventoryWithdrawal'])->name('supplierInventoryWithdrawal');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'show'])->middleware('can:view,inventoryWithdrawal')->name('show');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/items', [InventoryWithdrawalController::class, 'items'])->middleware('can:create,' . InventoryWithdrawal::class)->name('items');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/print', [InventoryWithdrawalController::class, 'inventoryWithdrawalPrint'])->middleware('can:view,inventoryWithdrawal')->name('inventoryWithdrawalPrint');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/export', [InventoryWithdrawalController::class, 'export'])->middleware('can:view,inventoryWithdrawal')->name('export');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/submit', [InventoryWithdrawalController::class, 'submit'])->middleware('can:update,inventoryWithdrawal')->name('submit');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'destroy'])->middleware('can:delete,inventoryWithdrawal')->name('destroy');

        Route::get('inventory-withdrawals/{inventoryWithdrawal}/create-inventory', [InventoryWithdrawalController::class, 'createInventory'])->middleware('can:create,' . InventoryWithdrawal::class)->name('createInventory');
        Route::post('inventory-withdrawals/{inventoryWithdrawal}/save-to-inventory', [InventoryWithdrawalController::class, 'storeInventory'])->middleware('can:create,' . InventoryWithdrawal::class)->name('storeInventory');
    });

    Route::name('inventoryWithdrawalItems.')->group(function () {
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/create', [InventoryWithdrawalItemController::class, 'create'])->name('create');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/edit/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'edit'])->name('edit');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for item ingredients
     *
     * @return route
     */
    Route::name('itemIngredients.')->group(function () {
        Route::get('item-variants/item-ingredients', [ItemIngredientController::class, 'getIngredients'])->middleware('can:create,' . ItemIngredient::class)->name('getIngredients');
        Route::get('items/{item}/item-variants/{itemVariant}/ingredients/create', [ItemIngredientController::class, 'create'])->middleware('can:create,' . ItemIngredient::class)->name('create');
        Route::get('items/{item}/item-variants/{itemVariant}/ingredients/edit/{itemIngredient}', [ItemIngredientController::class, 'edit'])->middleware('can:update,itemIngredient')->name('edit');

        Route::post('items/{item}/item-variants/{itemVariant}/ingredients', [ItemIngredientController::class, 'store'])->middleware('can:create,' . ItemIngredient::class)->name('store');

        Route::put('items/{item}/item-variants/{itemVariant}/ingredients/{itemIngredient}', [ItemIngredientController::class, 'update'])->middleware('can:update,itemIngredient')->name('update');

        Route::delete('items/{item}/item-variants/{itemVariant}/ingredients/{itemIngredient}', [ItemIngredientController::class, 'destroy'])->middleware('can:delete,itemIngredient')->name('destroy');
    });

    /**
     * Routes for purchas planning
     *
     * @return route
     */
    Route::name('purchasePlannings.')->group(function () {
        Route::get('purchasePlannings', [PurchasePlanningController::class, 'index'])->middleware('can:viewAny,' . PurchasePlanning::class)->name('index');
        Route::get('purchasePlannings/{purchasePlanning}', [PurchasePlanningController::class, 'show'])->middleware('can:view,purchasePlanning')->name('show');
        Route::get('purchasePlannings/{purchasePlanning}/purchase-request/attach', [PurchasePlanningController::class, 'attachPurchaseRequestForm'])->middleware('can:update,purchasePlanning')->name('attachPurchaseRequestForm');

        Route::post('purchasePlannings/{purchasePlanning}/purchase-request', [PurchasePlanningController::class, 'attachPurchaseRequestStore'])->middleware('can:update,purchasePlanning')->name('attachPurchaseRequestStore');
        Route::delete('purchasePlannings/{purchasePlanning}/purchase-request/{purchaseRequest}', [PurchasePlanningController::class, 'detachPurchaseRequest'])->middleware('can:update,purchasePlanning')->name('detachPurchaseRequest');

        Route::delete('purchasePlannings/{purchasePlanning}', [PurchasePlanningController::class, 'destroy'])->middleware('can:delete,purchasePlanning')->name('destroy');
    });

    /**
     * Routes for floating inventory
     *
     * @return route
     */
    Route::name('floatingInventories.')->group(function () {
        Route::get('floating-inventories', [FloatingInventoryController::class, 'index'])->middleware('can:viewAny,' . FloatingInventory::class)->name('index');
        Route::get('floating-inventories/{floatingInventory}/update-item-cost', [FloatingInventoryController::class, 'cartItemCost'])->middleware('can:update,floatingInventory')->name('cartItemCost');

        Route::put('floating-inventories/{floatingInventory}', [FloatingInventoryController::class, 'cartItemCostStore'])->middleware('can:update,floatingInventory')->name('cartItemCostStore');
    });

    /**
     * Routes for petty cash
     *
     * @return route
     */
    Route::name('pettyCashes.')->group(function () {
        Route::get('petty-cashes', [PettyCashController::class, 'index'])->middleware('can:viewAny,' . PettyCash::class)->name('index');
        Route::get('petty-cashes/{pettyCash}', [PettyCashController::class, 'show'])->middleware('can:view,pettyCash')->name('show');

        Route::get('petty-cashes/{pettyCash}/submit', [PettyCashController::class, 'submit'])->middleware('can:update,pettyCash')->name('submit');

        Route::delete('petty-cashes/{pettyCash}', [PettyCashController::class, 'destroy'])->middleware('can:delete,pettyCash')->name('destroy');
    });

    /**
     * Routes for petty cash disbursement
     *
     * @return route
     */
    Route::name('pettyCashDisbursements.')->group(function () {
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/create', [PettyCashDisbursementController::class, 'create'])->middleware('can:create,' . PettyCashDisbursement::class)->name('create');
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/edit/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'edit'])->middleware('can:update,pettyCashDisbursement')->name('edit');
        Route::get('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'show'])->middleware('can:view,pettyCashDisbursement')->name('show');

        Route::post('petty-cashes/{pettyCash}/petty-cash-disbursement', [PettyCashDisbursementController::class, 'store'])->middleware('can:create,' . PettyCashDisbursement::class)->name('store');

        Route::put('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'update'])->middleware('can:update,pettyCashDisbursement')->name('update');

        Route::delete('petty-cashes/{pettyCash}/petty-cash-disbursement/{pettyCashDisbursement}', [PettyCashDisbursementController::class, 'destroy'])->middleware('can:delete,pettyCashDisbursement')->name('destroy');
    });

    /**
     * Routes for employee benefit type
     *
     * @return route
     */
    Route::name('employeeBenefitTypes.')->group(function () {
        Route::get('employee-benefit-types', [EmployeeBenefitTypeController::class, 'index'])->middleware('can:viewAny,' . EmployeeBenefitType::class)->name('index');
        Route::get('employee-benefit-types/{employeeBenefitType}', [EmployeeBenefitTypeController::class, 'show'])->middleware('can:view,employeeBenefitType')->name('show');
    });

    /**
     * Routes for employee commission
     *
     * @return route
     */
    Route::name('employeeCommissions.')->group(function () {
        Route::get('employee-commissions', [EmployeeCommissionController::class, 'index'])->name('index');
        Route::get('employee-commissions/users', [EmployeeCommissionController::class, 'users'])->name('users');
        Route::get('employee-commissions/teams', [EmployeeCommissionController::class, 'teams'])->name('teams');
        Route::get('employee-commissions/employees', [EmployeeCommissionController::class, 'employees'])->name('employees');
        Route::get('employee-commissions/salespersons', [EmployeeCommissionController::class, 'salespersons'])->name('salespersons');
        Route::get('employee-commissions/commission-types', [EmployeeCommissionController::class, 'commissionTypes'])->name('commissionTypes');
        Route::get('employee-commissions/{employeeCommission}', [EmployeeCommissionController::class, 'show'])->name('show');
    });

    /** Routes for employee Rates
     *
     * @return route
     */
    Route::name('employeeRates.')->group(function () {
        Route::get('employee-rates', [EmployeeRateController::class, 'index'])->middleware('can:viewAny,' . EmployeeRate::class)->name('index');
        Route::get('employee-rates/edit/{employeeRate}', [EmployeeRateController::class, 'edit'])->middleware('can:update,employeeRate')->name('edit');
        Route::get('employee-rates/{employeeRate}', [EmployeeRateController::class, 'show'])->middleware('can:view,employeeRate')->name('show');

        Route::put('employee-rates/{employeeRate}', [EmployeeRateController::class, 'update'])->middleware('can:update,employeeRate')->name('update');

        Route::delete('employee-rates/{employeeRate}', [EmployeeRateController::class, 'destroy'])->middleware('can:delete,employeeRate')->name('destroy');
    });

    /**
     * Routes for department
     *
     * @return route
     */
    Route::name('departments.')->group(function () {
        Route::get('department', [DepartmentController::class, 'index'])->middleware('can:viewAny,' . Department::class)->name('index');
        Route::get('department/{department}', [DepartmentController::class, 'show'])->middleware('can:view,department')->name('show');

        Route::delete('department/{department}', [DepartmentController::class, 'destroy'])->middleware('can:delete,department')->name('destroy');
    });

    /**
     * Routes for employee benefit
     *
     * @return route
     */
    Route::name('employeeBenefits.')->group(function () {
        Route::get('employee-benefit', [EmployeeBenefitController::class, 'index'])->middleware('can:viewAny,' . EmployeeBenefit::class)->name('index');
        Route::get('employee-benefit/employees', [EmployeeBenefitController::class, 'employees'])->name('employees');
        Route::get('employee-benefit/employeeBenefitTypes', [EmployeeBenefitController::class, 'employeeBenefitTypes'])->name('employeeBenefitTypes');
        Route::get('employee-benefit/{employeeBenefit}', [EmployeeBenefitController::class, 'show'])->middleware('can:view,employeeBenefit')->name('show');

        Route::delete('employee-benefit/{employeeBenefit}', [EmployeeBenefitController::class, 'destroy'])->middleware('can:delete,employeeBenefit')->name('destroy');
    });

    /**
     * Routes for employee job
     *
     * @return route
     */
    Route::name('employeeJobs.')->group(function () {
        Route::get('employee-job', [EmployeeJobController::class, 'index'])->middleware('can:viewAny,' . EmployeeJob::class)->name('index');
        Route::get('employee-jobs/departments', [EmployeeJobController::class, 'getDepartments'])->middleware('can:viewAny,' . EmployeeJob::class)->name('departments');
        Route::get('employee-jobs/employee-rates', [EmployeeJobController::class, 'getEmployeeRates'])->middleware('can:viewAny,' . EmployeeJob::class)->name('employeeRates');
        Route::get('employees/{employee}/employee-job/create', [EmployeeJobController::class, 'create'])->middleware('can:create,' . EmployeeJob::class)->name('create');
        Route::get('employees/{employee}/employee-job/edit/{employeeJob}', [EmployeeJobController::class, 'edit'])->middleware('can:update,employeeJob')->name('edit');
        Route::get('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'show'])->middleware('can:view,employeeJob')->name('show');

        Route::post('employees/{employee}/employee-job', [EmployeeJobController::class, 'store'])->middleware('can:create,' . EmployeeJob::class)->name('store');

        Route::put('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'update'])->middleware('can:update,employeeJob')->name('update');

        Route::delete('employees/{employee}/employee-job/{employeeJob}', [EmployeeJobController::class, 'destroy'])->middleware('can:delete,employeeJob')->name('destroy');
    });

    /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('claimTypes.')->group(function () {
        Route::get('claim-types', [ClaimTypeController::class, 'index'])->middleware('can:viewAny,' . ClaimType::class)->name('index');
    });

    /**
     * Routes for claim
     *
     * @return route
     */
    Route::name('claims.')->group(function () {
        Route::get('claims', [ClaimController::class, 'index'])->middleware('can:viewAny,' . Claim::class)->name('index');
        Route::get('claims/claim-types', [ClaimController::class, 'claimTypes'])->name('claimTypes');
        Route::get('claims/partners', [ClaimController::class, 'getPartners'])->middleware('can:create,' . Claim::class)->name('getPartners');
    });

    /**
     * Routes for manual bad order
     *
     * @return route
     */
    Route::name('badOrders.')->group(function () {
        Route::get('bad-orders', [BadOrderController::class, 'index'])->middleware('can:viewAny,' . BadOrder::class)->name('index');
        Route::get('bad-orders/edit/{badOrder}', [BadOrderController::class, 'edit'])->middleware('can:update,badOrder')->name('edit');
        Route::get('bad-orders/{badOrder}', [BadOrderController::class, 'show'])->middleware('can:view,badOrder')->name('show');
        Route::get('bad-orders/{badOrder}/print', [BadOrderController::class, 'badOrderPrint'])->middleware('can:view,badOrder')->name('badOrderPrint');

        Route::get('bad-orders/{badOrder}/cart-item', [BadOrderController::class, 'showCartItem'])->middleware('can:view,badOrder')->name('showCartItem');

        Route::get('bad-orders/{badOrder}/categories', [BadOrderController::class, 'categories'])->middleware('can:create,' . BadOrder::class)->name('categories');
        Route::get('bad-orders/{badOrder}/items', [BadOrderController::class, 'items'])->middleware('can:create,' . BadOrder::class)->name('items');
        Route::get('bad-orders/{badOrder}/suppliers', [BadOrderController::class, 'suppliers'])->middleware('can:create,' . BadOrder::class)->name('suppliers');
        Route::get('bad-orders/{badOrder}/submit', [BadOrderController::class, 'submit'])->middleware('can:update,badOrder')->name('submit');

        Route::put('bad-orders/{badOrder}', [BadOrderController::class, 'update'])->middleware('can:update,badOrder')->name('update');

        Route::delete('bad-orders/{badOrder}', [BadOrderController::class, 'destroy'])->middleware('can:delete,badOrder')->name('destroy');
    });

    /**
     * Routes for bad order items
     *
     * @return route
     */
    Route::name('badOrderItems.')->group(function () {
        Route::get('bad-orders/{badOrder}/bad-order-items/create', [BadOrderItemController::class, 'create'])->middleware('can:create,' . BadOrderItem::class)->name('create');
        Route::get('bad-orders/{badOrder}/bad-order-items/edit/{badOrderItem}', [BadOrderItemController::class, 'edit'])->middleware('can:update,badOrderItem')->name('edit');

        Route::delete('bad-orders/{badOrder}/bad-order-items/{badOrderItem}', [BadOrderItemController::class, 'destroy'])->middleware('can:delete,badOrderItem')->name('destroy');
    });

    /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('payrolls.')->group(function () {
        Route::get('payrolls', [PayrollController::class, 'index'])->middleware('can:viewAny,' . Payroll::class)->name('index');
        Route::get('payrolls/{payroll}', [PayrollController::class, 'show'])->middleware('can:view,payroll')->name('show');
        Route::get('payrolls/{payroll}/payroll-print', [PayrollController::class, 'payrollPrint'])->middleware('can:view,payroll')->name('payrollPrint');
        Route::get('payrolls/{payroll}/payrollSummaryExport', [PayrollController::class, 'payrollSummaryExport'])->middleware('can:view,payroll')->name('payrollSummaryExport');
        Route::get('payrolls/{payroll}/submit', [PayrollController::class, 'submit'])->middleware('can:update,payroll')->name('submit');

        Route::delete('payrolls/{payroll}', [PayrollController::class, 'destroy'])->middleware('can:delete,payroll')->name('destroy');
    });

    /**
     * Routes for payslip
     *
     * @return route
     */
    Route::name('payslips.')->group(function () {
        Route::get('payslips/employee-loans', [PayslipController::class, 'employeeLoans'])->middleware('can:viewAny,' . Payslip::class)->name('employeeLoans');
        Route::get('payslip-items/holidays', [PayslipController::class, 'getHolidays'])->middleware('can:viewAny,' . Payslip::class)->name('getHolidays');
        Route::get('payslip-items/employee-benefits', [PayslipController::class, 'employeeBenefits'])->middleware('can:viewAny,' . Payslip::class)->name('employeeBenefits');
        Route::get('payrolls/{payroll}/payslip/{payslip}', [PayslipController::class, 'show'])->middleware('can:view,payslip')->name('show');
        Route::get('payrolls/{payroll}/payslip/{payslip}/payslip-print', [PayslipController::class, 'payslipPrint'])->middleware('can:view,payslip')->name('payslipPrint');

        Route::post('payrolls/{payroll}/payslip/{payslip}/employee-benefit', [PayslipController::class, 'attachEmployeeBenefitStore'])->middleware('can:update,payslip')->name('attachEmployeeBenefitStore');

        Route::delete('payrolls/{payroll}/payslip/{payslip}/employee-benefit/{employeeBenefit}', [PayslipController::class, 'detachEmployeeBenefit'])->middleware('can:update,payslip')->name('detachEmployeeBenefit');
    });

    Route::name('admin.')->group(function () {
        // Routes for roles
        Route::get('admin/roles', [AdminController::class, 'rolesIndex'])->middleware('can:viewAny,' . Role::class)->name('roles.index');
        Route::get('admin/roles/{role}', [AdminController::class, 'rolesShow'])->middleware('can:view,role')->name('roles.show');

        Route::get('admin/roles/{role}/add/permission', [AdminController::class, 'rolesAddPermission'])->middleware('can:update,role')->name('roles.add-permission');
        Route::put('admin/roles/{role}/add', [AdminController::class, 'rolesAddPermissionStore'])->middleware('can:update,role')->name('roles.add-permission-store');

        Route::get('admin/roles/{role}/remove/permission/{permission}', [AdminController::class, 'rolesRemovePermission'])->middleware('can:update,role')->name('roles.remove-permission');

        // Routes for permissions
        Route::get('admin/permissions', [AdminController::class, 'permissionsIndex'])->middleware('can:viewAny,' . Permission::class)->name('permissions.index');
        Route::get('admin/permissions/{permission}', [AdminController::class, 'permissionsShow'])->middleware('can:view,permission')->name('permissions.show');

        Route::get('admin/permissions/{permission}/add/role', [AdminController::class, 'permissionsAddRole'])->middleware('can:update,role')->name('permissions.add-role');
        Route::put('admin/permissions/{permission}/add', [AdminController::class, 'permissionsAddRoleStore'])->middleware('can:update,role')->name('permissions.add-role-store');

        Route::get('admin/permissions/{permission}/remove/role/{role}', [AdminController::class, 'permssionsRemoveRole'])->middleware('can:update,role')->name('permissions.remove-role');
    });

    /**
     * Routes for claim type
     *
     * @return route
     */
    Route::name('supplierReports.')->group(function () {
        Route::get('supplier-reports', [SupplierReportController::class, 'index'])->name('index');
        Route::get('supplier-reports/all-items', [SupplierReportController::class, 'viewAllItems'])->name('viewAllItems');
        Route::get('supplier-reports/all-customers', [SupplierReportController::class, 'allCustomers'])->name('allCustomers');
        Route::get('supplier-reports/all-categories', [SupplierReportController::class, 'allCategories'])->name('allCategories');
        Route::get('supplier-reports/nka-all-customers', [SupplierReportController::class, 'nkaViewAllCustomers'])->name('nkaViewAllCustomers');
        Route::get('supplier-reports/nka-all-categories', [SupplierReportController::class, 'nkaViewAllCategories'])->name('nkaViewAllCategories');
        Route::get('supplier-reports/nka-all-areas', [SupplierReportController::class, 'nkaViewAllAreas'])->name('nkaViewAllAreas');
        Route::get('supplier-reports/year-to-date', [SupplierReportController::class, 'salesByMonth'])->name('salesByMonth');
        Route::get('supplier-reports/sales-by-item', [SupplierReportController::class, 'salesByItem'])->name('salesByItem');
        Route::get('supplier-reports/item-placement', [SupplierReportController::class, 'itemPlacement'])->name('itemPlacement');
        Route::get('supplier-reports/inventory-withdrawals', [SupplierReportController::class, 'inventoryWithdrawals'])->name('inventoryWithdrawals');
        Route::get('supplier-reports/customer-categories', [SupplierReportController::class, 'customerCategories'])->name('customerCategories');
        Route::get('supplier-reports/inventory-withdrawal-items', [SupplierReportController::class, 'supplierInventoryWithdrawalItems'])->name('supplierInventoryWithdrawalItems');
        Route::get('supplier-reports/national-key-accounts', [SupplierReportController::class, 'nationalKeyAccounts'])->name('nationalKeyAccounts');
        Route::get('supplier-reports/national-key-accounts/top-items', [SupplierReportController::class, 'nkaViewAllItems'])->name('nkaViewAllItems');
        Route::get('supplier-reports/comparative-sales/items', [SupplierReportController::class, 'comparativeSalesPerItem'])->name('comparativeSalesPerItem');
        Route::get('supplier-reports/supplierInventory', [SupplierReportController::class, 'supplierInventory'])->name('supplierInventory');
        Route::get('supplier-reports/export', [SupplierReportController::class, 'export'])->name('export');
        Route::get('supplier-reports/{item}/sales-by-item-details', [SupplierReportController::class, 'salesByItemDetails'])->name('salesByItemDetails');
        Route::get('supplier-reports/customer-sales-details/{customer}', [SupplierReportController::class, 'customerSalesDetails'])->name('customerSalesDetails');
        Route::get('supplier-reports/customer-sales-report/export', [SupplierReportController::class, 'exportCustomerSalesReport'])->name('exportCustomerSalesReport');
        Route::get('supplier-reports/supplier-channel/export', [SupplierReportController::class, 'exportSupplierChannel'])->name('exportSupplierChannel');
        Route::get('supplier-reports/supplier-area/export', [SupplierReportController::class, 'exportSupplierArea'])->name('exportSupplierArea');
        Route::get('supplier-reports/item-placement/{item}/total-customers-placement', [SupplierReportController::class, 'totalCustomersPlacement'])->name('totalCustomersPlacement');
    });

    /**
     * Routes for App Discount
     *
     * @return route
     */
    Route::name('appDiscounts.')->group(function () {
        Route::get('app-discounts', [AppDiscountController::class, 'index'])->middleware('can:viewAny,' . AppDiscount::class)->name('index');
    });

    /**
     * Routes for App Discount
     *
     * @return route
     */
    Route::name('teams.')->group(function () {
        Route::get('teams', [TeamController::class, 'index'])->middleware('can:viewAny,' . Team::class)->name('index');
        Route::get('teams/{team}', [TeamController::class, 'show'])->middleware('can:view,team')->name('show');
        Route::get('teams/{team}/users/attach', [TeamController::class, 'attachUserForm'])->middleware('can:update,team')->name('attachUserForm');

        Route::post('teams/{team}/user', [TeamController::class, 'attachUserStore'])->middleware('can:update,team')->name('attachUserStore');

        Route::delete('teams/{team}', [TeamController::class, 'destroy'])->middleware('can:delete,team')->name('destroy');
        Route::delete('teams/{team}/user/{user}/detach', [TeamController::class, 'detachUser'])->middleware('can:update,team')->name('detachUser');
    });

    Route::name('variants.')->group(function () {
        Route::get('variants', [VariantController::class, 'index'])->middleware('can:viewAny,' . Variant::class)->name('index');
        Route::get('variants/{variant}', [VariantController::class, 'show'])->middleware('can:view,variant')->name('show');

        Route::delete('variants/{variant}', [VariantController::class, 'destroy'])->middleware('can:delete,variant')->name('destroy');
    });

    Route::name('itemVariants.')->group(function () {
        Route::get('items/{item}/item-variants/variants', [ItemVariantController::class, 'variants'])->middleware('can:viewAny,' . ItemVariant::class)->name('variants');
        Route::get('items/{item}/item-variants/{itemVariant}', [ItemVariantController::class, 'show'])->middleware('can:view,itemVariant')->name('show');

        Route::delete('items/{item}/item-variants/{itemVariant}', [ItemVariantController::class, 'destroy'])->middleware('can:delete,itemVariant')->name('destroy');
    });

    Route::name('modifiers.')->group(function () {
        Route::get('modifiers', [ModifierController::class, 'index'])->middleware('can:viewAny,' . Modifier::class)->name('index');
        Route::get('modifiers/items', [ModifierController::class, 'items'])->middleware('can:create,' . Supplier::class)->name('items');
        Route::get('modifiers/list-of-modifiers', [ModifierController::class, 'getModifiers'])->name('getModifiers');
        Route::get('modifiers/list-of-categories', [ModifierController::class, 'getCategories'])->name('getCategories');
        Route::get('modifiers/{modifier}', [ModifierController::class, 'show'])->middleware('can:view,modifier')->name('show');
    });

    /**
     * Routes for Announcement
     *
     * @return route
     */
    Route::name('announcements.')->group(function () {
        Route::get('announcements', [AnnouncementController::class, 'index'])->middleware('can:viewAny,' . Announcement::class)->name('index');
        Route::get('announcements/create', [AnnouncementController::class, 'create'])->middleware('can:create,' . Announcement::class)->name('create');
        Route::get('announcements/edit/{announcement}', [AnnouncementController::class, 'edit'])->middleware('can:update,announcement')->name('edit');
        Route::get('announcements/{announcement}', [AnnouncementController::class, 'show'])->middleware('can:view,announcement')->name('show');

        Route::post('announcements', [AnnouncementController::class, 'store'])->middleware('can:create,' . Announcement::class)->name('store');

        Route::put('announcements/{announcement}', [AnnouncementController::class, 'update'])->middleware('can:update,announcement')->name('update');

        Route::delete('announcements/{announcement}', [AnnouncementController::class, 'destroy'])->middleware('can:delete,announcement')->name('destroy');
    });

    /**
     * Routes for Manual Journal
     *
     * @return route
     */
    Route::name('manualJournals.')->group(function () {
        Route::get('manual-journals', [ManualJournalController::class, 'index'])->name('index');
        Route::get('manual-journals/create', [ManualJournalController::class, 'create'])->name('create');
        Route::get('manual-journals/customers', [ManualJournalController::class, 'customers'])->name('customers');
        Route::get('manual-journals/suppliers', [ManualJournalController::class, 'suppliers'])->name('suppliers');
        Route::get('manual-journals/employees', [ManualJournalController::class, 'employees'])->name('employees');
        Route::get('manual-journals/partners', [ManualJournalController::class, 'partners'])->name('partners');
        Route::get('manual-journals/{manualJournal}/show', [ManualJournalController::class, 'show'])->name('show');
        Route::get('manual-journals/{manualJournal}/edit', [ManualJournalController::class, 'edit'])->name('edit');
    });

    /**
     * Routes for Employee Shift
     *
     * @return route
     */
    Route::name('employeeShifts.')->group(function () {
        Route::get('employee-shifts', [EmployeeShiftController::class, 'index'])->middleware('can:viewAny,' . EmployeeShift::class)->name('index');
        Route::get('employee-shifts/create', [EmployeeShiftController::class, 'create'])->middleware('can:create,' . EmployeeShift::class)->name('create');
        Route::get('employee-shifts/edit/{employeeShift}', [EmployeeShiftController::class, 'edit'])->middleware('can:update,employeeShift')->name('edit');
        Route::get('employee-shifts/{employeeShift}', [EmployeeShiftController::class, 'show'])->middleware('can:view,employeeShift')->name('show');

        Route::post('employee-shifts', [EmployeeShiftController::class, 'store'])->middleware('can:create,' . EmployeeShift::class)->name('store');

        Route::put('employee-shifts/{employeeShift}', [EmployeeShiftController::class, 'update'])->middleware('can:update,employeeShift')->name('update');

        Route::delete('employee-shifts/{employeeShift}', [EmployeeShiftController::class, 'destroy'])->middleware('can:delete,employeeShift')->name('destroy');
    });

    /**
     * Routes for Employee Shift
     *
     * @return route
     */
    Route::name('employeeShiftHolidays.')->group(function () {
        Route::get('employee-shift-holidays', [EmployeeShiftHolidayController::class, 'index'])->middleware('can:viewAny,' . EmployeeShift::class)->name('index');
        Route::get('employee-shifts-holidays/{employeeShiftHoliday}', [EmployeeShiftHolidayController::class, 'show'])->middleware('can:view,employeeShiftHoliday')->name('show');

        Route::delete('employee-shifts-holidays/{employeeShiftHoliday}', [EmployeeShiftHolidayController::class, 'destroy'])->middleware('can:delete,employeeShiftHoliday')->name('destroy');
    });

    /**
     * Route for tables
     * 
     * @return route
     */
    Route::name('tables.')->group(function () {
        Route::get('tables', [TableController::class, 'index'])->middleware('can:viewAny,' . Table::class)->name('index');
    });

    /**
     * Route for reasons
     * 
     * @return route
     */
    Route::name('reasons.')->group(function () {
        Route::get('reasons', [ReasonController::class, 'index'])->middleware('can:viewAny,' . Reason::class)->name('index');
    });

    Route::name('wallets.')->group(function () {
        Route::get('wallets', [WalletController::class, 'index'])->middleware('can:viewAny,' . Customer::class)->name('index');
        Route::get('wallets/transactions/{wallet}', [WalletController::class, 'transactions'])->middleware('can:viewAny,' . Customer::class)->name('transactions');
    });

    Route::name('purchaseDashboards.')->group(function () {
        Route::get('purchase-dashboards', [PurchaseDashboardController::class, 'index'])->middleware('can:viewAny,' . PurchaseOrder::class)->name('index');
    });

    Route::name('employeeDashboards.')->group(function () {
        Route::get('employee-dashboards', [EmployeeDashboardController::class, 'index'])->name('index');
    });

    Route::name('overtimes.')->group(function () {
        Route::get('overtimes', [OvertimeController::class, 'index'])->name('index');
        Route::get('payslip-items/overtimes', [OvertimeController::class, 'getPayslipItemOvertimes'])->name('getPayslipItemOvertimes');
    });

    /**
     * Routes for employee benefit
     *
     * @return route
     */
    Route::name('employeeAllowances.')->group(function () {
        Route::get('employee-allowance', [EmployeeAllowanceController::class, 'index'])->middleware('can:viewAny,' . EmployeeBenefit::class)->name('index');
        Route::get('employee-allowance/employees', [EmployeeAllowanceController::class, 'employees'])->name('employees');
    });

    /**
     * Routes for payslip deduction types.
     * 
     * @return route
     */
    Route::name('payslipDeductionTypes.')->group(function () {
        Route::get('payslip-deduction-types', [PayslipDeductionTypeController::class, 'index'])->name('index');
        Route::get('payslip/deduction-types', [PayslipDeductionTypeController::class, 'getPayslipDeductionTypes'])->name('getPayslipDeductionTypes');
    });

    /**
     * Routes for cash advances.
     * 
     * @return route
     */
    Route::name('cashAdvances.')->group(function () {
        Route::get('cash-advances', [CashAdvanceController::class, 'index'])->name('index');
        Route::get('cash-advances/employees', [CashAdvanceController::class, 'employees'])->name('employees');
        Route::get('cash-advances/employees/payslips', [CashAdvanceController::class, 'payslips'])->name('payslips');
        Route::get('cash-advances/{cashAdvance}', [CashAdvanceController::class, 'show'])->name('show');
    });

    /**
     * Routes for empoloyee loans.
     * 
     * @return route
     */
    Route::name('employeeLoans.')->group(function () {
        Route::get('employee-loans', [EmployeeLoanController::class, 'index'])->name('index');
        Route::get('employee-loans/employees', [EmployeeLoanController::class, 'employees'])->name('employees');
        Route::get('employee-loans/employee-benefit-types', [EmployeeLoanController::class, 'employeeBenefitTypes'])->name('employeeBenefitTypes');
        Route::get('employee-loans/payments/employees/payslips', [CashAdvanceController::class, 'payslips'])->name('payslips');
        Route::get('employee-loans/{employeeLoan}', [EmployeeLoanController::class, 'show'])->name('show');
    });

    /**
     * Route for salesReturns
     * 
     * @return route
     */
    Route::name('salesReturns.')->group(function () {
        Route::get('sales-returns', [SalesReturnController::class, 'index'])->name('index');
        Route::get('sales-returns/{salesReturn}', [SalesReturnController::class, 'show'])->name('show');
        Route::get('sales-returnss/{salesReturn}/print', [SalesReturnController::class, 'salesReturnPrint'])->name('salesReturnPrint');

        Route::get('sales-returns/{salesReturn}/categories', [SalesReturnController::class, 'categories'])->name('categories');
        Route::get('sales-returns/{salesReturn}/items', [SalesReturnController::class, 'items'])->name('items');
        Route::get('sales-returns/{salesReturn}/suppliers', [SalesReturnController::class, 'suppliers'])->name('suppliers');
        Route::get('sales-returns/{salesReturn}/submit', [SalesReturnController::class, 'submit'])->name('submit');
    });

    /**
     * Routes for sales return items
     *
     * @return route
     */
    Route::name('salesReturnItems.')->group(function () {
        Route::get('sales-returns/{salesReturn}/sales-return-items/create', [SalesReturnItemController::class, 'create'])->name('create');
        Route::get('sales-returns/{salesReturn}/sales-return-items/edit/{salesReturnItem}', [SalesReturnItemController::class, 'edit'])->name('edit');

        Route::delete('sales-returns/{salesReturn}/sales-return-items/{salesReturnItem}', [SalesReturnItemController::class, 'destroy'])->name('destroy');
    });


    /**
     * Routes for Service Charge
     *
     * @return route
     */
    Route::name('serviceCharges.')->group(function () {
        Route::get('service-charges', [ServiceChargeController::class, 'index'])->middleware('can:viewAny,' . ServiceCharge::class)->name('index');
    });

    Route::name('tasks.')->group(function () {
        Route::get('tasks', [TaskController::class, 'index'])->name('index');
        Route::get('tasks/users', [TaskController::class, 'users'])->name('users');
        Route::get('tasks/{task}', [TaskController::class, 'show'])->name('show');
    });

    /**
     * Route for borrowers
     * 
     * @return route
     */
    Route::name('borrowerGroups.')->group(function () {
        Route::get('borrower-groups', [BorrowerGroupController::class, 'index'])->name('index');
        Route::get('borrower-groups/{borrowerGroup}', [BorrowerGroupController::class, 'show'])->name('show');
    });

    /**
     * Route for borrowers
     * 
     * @return route
     */
    Route::name('borrowers.')->group(function () {
        Route::get('borrowers', [BorrowerController::class, 'index'])->name('index');
        Route::get('borrowers/export', [BorrowerController::class, 'export'])->name('export');
        Route::get('borrowers/export-borrower-loans', [BorrowerController::class, 'exportBorrowerLoans'])->name('exportBorrowerLoans');
        Route::get('borrowers/borrowers', [BorrowerController::class, 'borrowers'])->name('borrowers');
        Route::get('borrowers/customers', [BorrowerController::class, 'customers'])->name('customers');
        Route::get('borrowers/borrower-applications', [BorrowerController::class, 'borrowerApplications'])->name('borrowerApplications');
        Route::get('borrowers/loans/{loan}/loan-applications/{borrowerApplication}', [BorrowerController::class, 'loanApplicationDetails'])->name('loanApplicationDetails');
        Route::get('borrowers/{borrower}/bank-transactions', [BorrowerController::class, 'borrowerBankTransactions'])->name('borrowerBankTransactions');
        Route::post('borrowers/{borrower}/loans/{loan}/generate-amortizations/confirmed', [BorrowerController::class, 'confirmedAmortizations'])->name('confirmedAmortizations');
        Route::get('borrowers/borrower-applications/export', [BorrowerController::class, 'exportBorrowerApplications'])->name('exportBorrowerApplications');
        Route::post('borrowers/loan-calculator/calculator-generate-amortizations', [BorrowerController::class, 'calculatorGenerateAmortizations'])->name('calculatorGenerateAmortizations');
        Route::get('borrowers/{borrower}/loan-files', [BorrowerController::class, 'borrowerLoanFiles'])->name('borrowerLoanFiles');
        Route::get('borrowers/{borrower}/comments', [BorrowerController::class, 'borrowerComments'])->name('borrowerComments');
        Route::post('borrowers/{borrower}/loans/{loan}/generate-amortizations', [BorrowerController::class, 'generateAmortizations'])->name('generateAmortizations');
        Route::get('borrowers/{borrower}', [BorrowerController::class, 'show'])->name('show');
        Route::get('borrowers/edit/{borrower}', [BorrowerController::class, 'edit'])->name('edit');
        Route::put('borrowers/{borrower}', [BorrowerController::class, 'update'])->name('update');
    });

    /**
     * Route for borrowers
     * 
     * @return route
     */
    Route::name('customerDivisions.')->group(function () {
        Route::get('customer-divisions', [CustomerDivisionController::class, 'index'])->name('index');
        Route::get('customer-divisions/{customerDivision}', [CustomerDivisionController::class, 'show'])->name('show');
    });

    /**
     * Route for collateral types
     * 
     * @return route
     */
    Route::name('collateralTypes.')->group(function () {
        Route::get('collateral-types', [CollateralTypeController::class, 'index'])->name('index');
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

    /**
     * Routes for document histories.
     */
    Route::name('documentHistories.')->group(function () {
        Route::get('document-histories/{documentType}', [DocumentHistoryController::class, 'index'])->name('index');
    });

    /**
     * Routes for BankTransactions
     */
    Route::name('banks.')->group(function () {
        Route::get('banks', [BankController::class, 'index'])->name('index');
        Route::get('banks/{bank}/bank-transactions', [BankController::class, 'transactions'])->name('transactions');
    });

    /**
     * Routes for BankTransactions
     */
    Route::name('bankTransactions.')->group(function () {
        Route::get('/bank-transaction', [BankTransactionController::class, 'index'])->name('index');
        Route::get('bank-transactions', [BankTransactionController::class, 'transactions'])->name('transactions');
        Route::get('bank-transactions/system-transactions', [BankTransactionController::class, 'selectTransactions'])->name('selectTransactions');
        Route::get('bank-transactions/disbursements', [BankTransactionController::class, 'selectDisbursements'])->name('selectDisbursements');
        Route::get('bank-transactions/payments', [BankTransactionController::class, 'selectPayments'])->name('selectPayments');
        Route::get('bank-transactions/banks', [BankTransactionController::class, 'selectBanks'])->name('selectBanks');
    });

    Route::name('inventoryWithdrawalGroups.')->group(function () {
        Route::get('inventory-withdrawal-groups', [InventoryWithdrawalGroupController::class, 'index'])->name('index');
        Route::get('inventory-withdrawal-groups/inventory-withdrawals-list', [InventoryWithdrawalGroupController::class, 'inventoryWithdrawals'])->name('inventoryWithdrawals');
        Route::get('inventory-withdrawal-groups/{inventoryWithdrawalGroup}', [InventoryWithdrawalGroupController::class, 'show'])->name('show');
    });

    Route::name('printableTemplates.')->group(function () {
        Route::get('printable-templates/{printableTemplate}/loans/{loan}/print', [PrintableTemplateController::class, 'print'])->name('print');
    });

    Route::get('{route}/{id}/documents', [MediaController::class, 'show'])->name('medias.show');
    Route::get('{route}/{id}/document/attach', [MediaController::class, 'attachDocumentForm'])->name('medias.attachDocumentForm');
    Route::post('{route}/{id}/document', [MediaController::class, 'attachDocumentStore'])->name('medias.attachDocumentStore');
    Route::get('{route}/{id}/documents/{document}/detach', [MediaController::class, 'detachDocument'])->name('medias.detachDocument');

    Route::get('{route}/{id}/document/attachProfilePhotoForm', [MediaController::class, 'attachProfilePhotoForm'])->name('medias.attachProfilePhotoForm');
    Route::post('{route}/{id}/profile-photo', [MediaController::class, 'attachProfilePhotoStore'])->name('medias.attachProfilePhotoStore');
    Route::get('{route}/{id}/profile-photo/{profilePhoto}/detachProfile', [MediaController::class, 'detachProfilePhoto'])->name('medias.detachProfilePhoto');

    Route::get('calendar-event', [CalenderController::class, 'index']);
    Route::post('calendar-crud-ajax', [CalenderController::class, 'calendarEvents']);
});

// Add this route to your existing routes

Route::get('/loans/repayment/{amortizationScheduleId}', function ($amortizationScheduleId) {
    $collectionTransaction = \App\Models\CollectionTransaction::where('amortization_schedule_id', $amortizationScheduleId)
        ->where('source_type', \App\Models\AmortizationSchedule::class)
        ->first();
    
    if (!$collectionTransaction) {
        return redirect()->back()->with('error', 'No collection transaction found for this amortization schedule.');
    }
    
    return redirect()->route('payments.repayment', [
        $collectionTransaction->collection_id, 
        $collectionTransaction->id
    ]);
})->name('loans.repayment');

include 'web/savings-accounts/savings-accounts.route.php';

include 'web/charts/sales.route.php';
include 'web/dashboard/sales_summary.route.php';
include 'web/items/items.route.php';
include 'web/accounting/accounting.route.php';
include 'web/lending/dashboard.route.php';
include 'web/lending/loans.route.php';
include 'web/payables/payable_vouchers.route.php';
include 'web/assets/assets.route.php';


Route::middleware('auth')->prefix('chat-api')->group(function () {
    Route::get('/user', [App\Http\Controllers\Api\UserController::class, 'currentUser']);
    Route::get('/users', [App\Http\Controllers\Api\UserController::class, 'index']);
    Route::post('/users/details', [App\Http\Controllers\Api\UserController::class, 'getUserDetails']);
});

