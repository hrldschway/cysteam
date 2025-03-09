<?php

use App\Http\Controllers\Api\AccountingReportController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\Auth\AuthenticationController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\TruckingController;
use App\Http\Controllers\Api\PurchaseRequestController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ApiReportController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CollectionController;
use App\Http\Controllers\Api\FloatingInventoryController;
use App\Http\Controllers\Api\CollectionTransactionController;
use App\Http\Controllers\Api\ExpenseDistributionController;
use App\Http\Controllers\Api\InventoryAdjustmentController;
use App\Http\Controllers\Api\InventoryCountDiscrepancyController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InventoryWithdrawalController;
use App\Http\Controllers\Api\InventoryWithdrawalItemController;
use App\Http\Controllers\Api\ModifierController;
use App\Http\Controllers\Api\ItemIngredientController;
use App\Http\Controllers\Api\ModeOfPaymentController;
use App\Http\Controllers\Api\ModifierItemController;
use App\Http\Controllers\Api\NotServedItemController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VariantController;
use App\Http\Controllers\Api\PurchaseOrderItemController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\ReceiptEntryController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\RefundController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;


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

Route::middleware('auth')->group(function () {
	Route::get('/chat/users', 'App\Http\Controllers\ChatController@getUsers');
    Route::get('/user', 'App\Http\Controllers\ChatController@getCurrentUser');
	Route::get('/chat/supabase-token', 'App\Http\Controllers\ChatController@getSupabaseToken');
});

Route::name('api.auth.')->prefix('auth')->group(function () {
    Route::post('login', [AuthenticationController::class, 'login'])->name('login');
    Route::post('register', [AuthenticationController::class, 'register'])->name('register');

    Route::group([
        'middleware' => 'auth:api'
    ], function () {
        Route::get('logout', [AuthenticationController::class, 'logout'])->name('logout');
        Route::get('user', [AuthenticationController::class, 'user'])->name('user');
    });
});

Route::name('api.')->middleware('auth:api')->group(function () {
    /**
     * Routes for Truckings.
     *
     * @return route
     */
    Route::name('truckings.')->group(function () {
        Route::get('truckings', [TruckingController::class, 'index'])->name('index');
        Route::post('truckings/validate', [TruckingController::class, 'validateTrucking'])->name('validateTrucking');
    });

    /**
     * Routes for Customers.
     *
     * @return route
     */
    Route::name('customers.')->group(function () {
        Route::get('customers', [CustomerController::class, 'index'])->name('index');
        Route::get('customers/{customer}/contact-number', [CustomerController::class, 'updateContactNumber'])->name('updateContactNumber');

        Route::post('customers', [CustomerController::class, 'create'])->name('create');

        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('update');
    });

    /**
     * Routes for Items.
     *
     * @return route
     */
    Route::name('items.')->group(function () {
        Route::get('items', [ItemController::class, 'index'])->name('index');
        Route::get('items-basic', [ItemController::class, 'getItems'])->name('getItems');
        Route::get('items/{item}', [ItemController::class, 'show'])->name('show');
        Route::get('items/{item}/variants', [ItemController::class, 'itemVariants'])->name('itemVariants');
        Route::get('items/{item}/counterparts', [ItemController::class, 'itemCounterparts'])->name('itemCounterparts');
        Route::get('items/{item}/modifiers', [ItemController::class, 'modifiers'])->name('modifiers');
        Route::get('items/{item}/sizes', [ItemController::class, 'getItemSizes'])->name('sizes');
        Route::get('items/{item}/inventory-histories', [ItemController::class, 'getInventoryHistories'])->name('inventoryHistories');

        Route::post('items', [ItemController::class, 'store'])->name('store');

        Route::put('items/{item}', [ItemController::class, 'update'])->name('update');
        Route::put('items/{item}/category', [ItemController::class, 'attachCategory'])->name('attachCategory');
        Route::put('items/{item}/variants', [ItemController::class, 'attachVariant'])->name('attachVariant');
        Route::put('items/{item}/counterparts', [ItemController::class, 'attachCounterpart'])->name('attachCounterpart');
        Route::put('items/{item}/section', [ItemController::class, 'attachSection'])->name('attachSection');
        Route::put('items/{item}/brand', [ItemController::class, 'attachBrand'])->name('attachBrand');
        Route::put('items/{item}/modifiers', [ItemController::class, 'attachModifier'])->name('attachModifier');

        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('destroy');
        Route::delete('items/{item}/category', [ItemController::class, 'detachCategory'])->name('detachCategory');
        Route::delete('items/{item}/variants/{itemVariant}', [ItemController::class, 'detachVariant'])->name('detachVariant');
        Route::delete('items/{item}/counterparts/{itemCounterpart}', [ItemController::class, 'detachCounterpart'])->name('detachCounterpart');
        Route::delete('items/{item}/section', [ItemController::class, 'detachSection'])->name('detachSection');
        Route::delete('items/{item}/brand', [ItemController::class, 'detachBrand'])->name('detachBrand');
        Route::delete('items/{item}/modifiers', [ItemController::class, 'detachModifier'])->name('detachModifier');
    });

    Route::name('inventoryCountDiscrepancies.')->group(function () {
        Route::post('inventory-count-discrepancies', [InventoryCountDiscrepancyController::class, 'store'])->name('store');
    });

    Route::name('inventories.')->group(function () {
        Route::get('inventories/expiry-watcher', [InventoryController::class, 'expiryWatcher'])->name('expiryWatcher');
        Route::get('inventories/valuation', [InventoryController::class, 'valuation'])->name('valuation');
        Route::get('inventories/item/{item}', [InventoryController::class, 'itemInventories'])->name('itemInventories');

        Route::post('inventories', [InventoryController::class, 'store'])->name('store');

        Route::put('inventories/{inventory}', [InventoryController::class, 'update'])->name('update');
    });

    Route::name('brands.')->group(function () {
        Route::get('brands', [BrandController::class, 'index'])->name('index');
        Route::get('brands/{brand}', [BrandController::class, 'show'])->name('show');

        Route::post('brands', [BrandController::class, 'store'])->name('store');

        Route::put('brands/{brand}', [BrandController::class, 'update'])->name('update');

        Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->name('destroy');
    });

    Route::name('categories.')->group(function () {
        Route::get('categories', [CategoryController::class, 'index'])->name('index');
        Route::get('categories/{category}', [CategoryController::class, 'show'])->name('show');

        Route::post('categories', [CategoryController::class, 'store'])->name('store');

        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('update');

        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::name('sections.')->group(function () {
        Route::get('sections', [SectionController::class, 'index'])->name('index');
        Route::get('sections/{section}', [SectionController::class, 'show'])->name('show');

        Route::post('sections', [SectionController::class, 'store'])->name('store');

        Route::put('sections/{section}', [SectionController::class, 'update'])->name('update');

        Route::delete('sections/{section}', [SectionController::class, 'destroy'])->name('destroy');
    });

    Route::name('variants.')->group(function () {
        Route::get('variants', [VariantController::class, 'index'])->name('index');
        Route::get('variants/{variant}', [VariantController::class, 'show'])->name('show');

        Route::post('variants', [VariantController::class, 'store'])->name('store');

        Route::put('variants/{variant}', [VariantController::class, 'update'])->name('update');

        Route::delete('variants/{variant}', [VariantController::class, 'destroy'])->name('destroy');
    });

    /**
     * Routes for Purchase Requests.
     *
     * @return route
     */
    Route::name('purchaseRequests.')->group(function () {
        Route::post('purchase-requests', [PurchaseRequestController::class, 'store'])->name('store');
    });

    /**
     * Routes for Expenses
     *
     * @return route
     */
    Route::name('expenses.')->group(function () {
        Route::get('expenses', [ExpenseController::class, 'index'])->name('index');
        Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->name('show');
        Route::post('expenses', [ExpenseController::class, 'store'])->name('store');
        Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->name('update');
        Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('destroy');
    });

    Route::name('expenseDistributions.')->group(function () {
        Route::get('expenses/{expense}/expense-distributions', [ExpenseDistributionController::class, 'index']);

        Route::post('expenses/{expense}/expense-distributions', [ExpenseDistributionController::class, 'store']);

        Route::delete('expenses/{expense}/expense-distributions/{expenseDistribution}', [ExpenseDistributionController::class, 'destroy']);
    });

    /**
     * Routes for Users
     *
     * @return route
     */
    Route::name('users.')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('index');
        Route::get('users/account-sales', [UserController::class, 'accountSales'])->name('accountSales');

        Route::put('users/update/personal-information', [UserController::class, 'update'])->name('update');
    });

    /**
     * Routes for Announcements
     *
     * @return route
     */
    Route::name('announcements.')->group(function () {
        Route::get('announcements', [AnnouncementController::class, 'index'])->name('index');
    });

    Route::name('modifiers.')->group(function () {
        Route::get('modifiers', [ModifierController::class, 'index'])->name('index');
        Route::get('modifiers/{modifier}', [ModifierController::class, 'show'])->name('show');
        Route::post('modifiers', [ModifierController::class, 'store'])->name('store');
        Route::put('modifiers/{modifier}', [ModifierController::class, 'update'])->name('update');
        Route::delete('modifiers/{modifier}', [ModifierController::class, 'destroy'])->name('destroy');
    });

    Route::name('modifierItems.')->group(function () {
        Route::get('modifiers/{modifier}/modifier-items', [ModifierItemController::class, 'index']);
        Route::get('modifiers/{modfiier}/modifier-items/{modifierItem}', [ModifierItemController::class, 'show']);

        Route::post('modifiers/{modifier}/modifier-items', [ModifierItemController::class, 'store']);

        Route::put('modifiers/{modifier}/modifier-items/{modifierItem}', [ModifierItemController::class, 'update']);

        Route::delete('modifiers/{modifier}/modifier-items/{modifierItem}', [ModifierItemController::class, 'destroy']);
    });

    Route::name('itemIngredients.')->group(function () {
        Route::get('item-variants/{itemVariant}/item-ingredients', [ItemIngredientController::class, 'itemVariantIngredients'])->name('itemVariantIngredients');
        Route::get('item-variants/{itemVariant}/item-ingredients/{itemIngredient}', [ItemIngredientController::class, 'show'])->name('show');
        Route::get('item-variants/{itemVariant}/unit-of-measurements', [ItemIngredientController::class, 'unitOfMeasurements'])->name('unitOfMeasurements');

        Route::post('item-variants/{itemVariant}/item-ingredients', [ItemIngredientController::class, 'store'])->name('store');

        Route::put('item-variants/{itemVariant}/item-ingredients/{itemIngredient}', [ItemIngredientController::class, 'update'])->name('update');

        Route::delete('item-variants/{itemVariant}/item-ingredients/{itemIngredient}', [ItemIngredientController::class, 'destroy'])->name('destroy');
    });

    Route::name('notServedItems.')->group(function () {
        Route::get('not-served-items', [NotServedItemController::class, 'index'])->name('index');
    });

    Route::name('collections.')->group(function () {
        Route::get('collections/{salesPerson?}', [CollectionController::class, 'index'])->name('index');
    });

    Route::name('modeOfPayments.')->group(function () {
        Route::get('mode-of-payments', [ModeOfPaymentController::class, 'index'])->name('index');
    });

    Route::name('collectionTransactions.')->group(function () {
        Route::get('collection-transactions/{collectionTransaction}/payments', [CollectionTransactionController::class, 'payments'])->name('payments');

        Route::post('collection-transactions/{collectionTransaction}/payment', [CollectionTransactionController::class, 'payment'])->name('payment');

        Route::put('collection-transactions/{collectionTransaction}/cancel', [CollectionTransactionController::class, 'cancel'])->name('cancel');
    });

    Route::name('floatingInventories.')->group(function () {
        Route::get('floating-inventories', [FloatingInventoryController::class, 'index'])->name('index');
    });

    Route::name('inventoryAdjustments.')->group(function () {
        Route::post('inventory-adjustments', [InventoryAdjustmentController::class, 'store'])->name('store');
    });

    Route::name('inventoryWithdrawals.')->group(function () {
        Route::get('inventory-withdrawals', [InventoryWithdrawalController::class, 'index'])->name('index');
        Route::get('inventory-withdrawals/employees', [InventoryWithdrawalController::class, 'employees'])->name('employees');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'show'])->name('show');

        Route::post('inventory-withdrawals', [InventoryWithdrawalController::class, 'store'])->name('store');

        Route::put('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'update'])->name('update');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}', [InventoryWithdrawalController::class, 'destroy'])->name('destroy');
    });

    Route::name('inventoryWithdrawalItems.')->group(function () {
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items', [InventoryWithdrawalItemController::class, 'index'])->name('index');
        Route::get('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'show'])->name('show');

        Route::post('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items', [InventoryWithdrawalItemController::class, 'store'])->name('store');

        Route::put('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'update'])->name('update');

        Route::delete('inventory-withdrawals/{inventoryWithdrawal}/inventory-withdrawal-items/{inventoryWithdrawalItem}', [InventoryWithdrawalItemController::class, 'destroy'])->name('destroy');
    });

    Route::name('purchaseOrders.')->group(function () {
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index'])->name('index');
        Route::get('purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');

        Route::post('purchase-orders', [PurchaseOrderController::class, 'store'])->name('store');
    });

    Route::name('purchaseOrderItems.')->group(function () {
        Route::get('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'index'])->name('index');
        Route::get('purchase-orders/{purchaseOrder}/items', [PurchaseOrderItemController::class, 'getItems'])->name('items');

        Route::post('purchase-orders/{purchaseOrder}/purchase-order-items', [PurchaseOrderItemController::class, 'store'])->name('store');
    });

    Route::name('receiptEntries.')->group(function () {
        Route::post('purchase-order-items/{purchaseOrderItem}/receipt-entry', [ReceiptEntryController::class, 'store'])->name('store');
    });

    Route::name('reports.')->group(function () {
        Route::get('reports/item-sales', [ApiReportController::class, 'itemSales'])->name('itemSales');
    });

    Route::name('warehouses.')->group(function () {
        Route::get('warehouses', [WarehouseController::class, 'index'])->name('index');
    });

    Route::name('accounting.')->prefix('accounting')->group(function () {
        Route::name('reports.')->prefix('reports')->group(function () {
            Route::name('profit-and-loss')->prefix('profit-and-loss')->group(function () {
                Route::get('yearly-report', [AccountingReportController::class, 'profitAndLossYearlyReport']);
                Route::get('monthly-report', [AccountingReportController::class, 'profitAndLostMonthlyReport']);
            });
        });
    });

    Route::name('suppliers')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index']);
    });
});


// For firestore
// Todo: add some security stuff here
Route::name('api.')->group(function () {
    Route::name('bookings.')->group(function () {
        Route::post('bookings', [BookingController::class, 'create'])->name('create');
    });

    Route::name('carts.')->group(function () {
        Route::post('carts', [CartController::class, 'store']);
        Route::post('carts/create-cart-with-item', [CartController::class, 'createCartWithItem'])->name('createCartWithItem');
        Route::post('void-cart', [CartController::class, 'void'])->name('voidCart');
    });

    Route::name('customers.')->group(function () {
        Route::get('customers/{customer}/reward-points', [CustomerController::class, 'customerRewardPoints'])->name('customerRewardPoints');
        Route::get('customers/{customer}/collection-transactions', [CustomerController::class, 'collectionTransactions'])->name('collectionTransactions');
        Route::get('collection-transactions/{collectionTransaction}/references', [CustomerController::class, 'collectionTransactionReferences'])->name('collectionTransactionReferences');

        Route::post('customers', [CustomerController::class, 'store']);
    });

    Route::get('sales-and-cost', [ApiReportController::class, 'salesAndCost'])->name('salesAndCost');
    Route::get('sales-and-cost-amount', [ApiReportController::class, 'salesAndCostAmount'])->name('salesAndCostAmount');

    Route::name('refunds.')->group(function () {
        Route::post('refund', [RefundController::class, 'refund'])->name('refund');
    });

    Route::post('items/{item}/upload/media', [ItemController::class, 'uploadMedia'])->name('uploadMedia');

    Route::name('expenses.')->group(function () {
        Route::post('expenses-with-distributions', [ExpenseController::class, 'storeWithExpenseDistribution']);
    });
});
