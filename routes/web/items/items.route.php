<?php

use Illuminate\Support\Facades\Route;
use App\Models\Item;
use App\Http\Controllers\ItemController;

Route::group(['middleware' => ['auth']], function () {
    /**
     * Routes for Item model.
     */
    Route::name('items.')->group(function () {
        Route::get('items', [ItemController::class, 'index'])->middleware('can:viewAny,' . Item::class)->name('index');
        Route::get('items/item-placement', [ItemController::class, 'itemPlacement'])->middleware('can:viewAny,' . Item::class)->name('itemPlacement');
        Route::get('item-inventory-movements', [ItemController::class, 'itemInventoryMovements'])->middleware('can:viewAny,' . Item::class)->name('itemInventoryMovements');
        Route::get('not-served-items', [ItemController::class, 'notServedItems'])->middleware('can:viewAny,' . Item::class)->name('notServedItems');
        Route::get('items/create', [ItemController::class, 'create'])->middleware('can:create,' . Item::class)->name('create');
        Route::get('items/income-chart-of-accounts', [ItemController::class, 'incomeChartOfAccounts'])->name('incomeChartOfAccounts');
        Route::get('items/inventory-chart-of-accounts', [ItemController::class, 'inventoryChartOfAccounts'])->name('inventoryChartOfAccounts');
        Route::get('items/expense-chart-of-accounts', [ItemController::class, 'expenseChartOfAccounts'])->name('expenseChartOfAccounts');
        Route::get('items/export', [ItemController::class, 'export'])->middleware('can:viewAny,' . Item::class)->name('export');
        Route::get('items/export-beginning-inventory-items', [ItemController::class, 'exportBeginningInventoryItems'])
            ->middleware('can:viewAny,' . Item::class)->name('exportBeginningInventoryItems');

        Route::get('items/suppliers', [ItemController::class, 'getSuppliers'])->middleware('can:create,' . Item::class)->name('getSuppliers');
        Route::get('items/item-variants/{item}', [ItemController::class, 'getItemVariants'])->middleware('can:create,' . Item::class)->name('getItemVariants');
        Route::get('items/related/{relatedModel?}/{parentId?}', [ItemController::class, 'getRelated'])->middleware('can:create,' . Item::class)->name('related');
        Route::get('items/import', [ItemController::class, 'importForm'])->middleware('can:viewAny,' . Item::class)->name('importForm');
        Route::get('items/import-beginning-inventory', [ItemController::class, 'importBeginningInventoryForm'])->middleware('can:create,' . Item::class)->name('importBeginningInventoryForm');
        Route::get('items/edit/{item}', [ItemController::class, 'edit'])->middleware('can:update,item')->name('edit');
        Route::get('items/{item}', [ItemController::class, 'show'])->middleware('can:view,item')->name('show');
        Route::get('items/item-placement/{item}/total-customers-placement', [ItemController::class, 'totalCustomersPlacement'])->middleware('can:viewAny,' . Item::class)->name('totalCustomersPlacement');
        Route::get('items/{item}/sizes', [ItemController::class, 'itemSizes'])->name('itemSizes');
        Route::get('items/{item}/export-customer-purchases', [ItemController::class, 'exportCustomerPurchases'])->middleware('can:view,item')->name('exportCustomerPurchases');
        Route::get('items/{item}/label/attach', [ItemController::class, 'attachLabelForm'])->middleware('can:update,item')->name('attachLabelForm');
        Route::get('items/{item}/manufacturer/attach', [ItemController::class, 'attachManufacturerForm'])->middleware('can:update,item')->name('attachManufacturerForm');
        Route::get('items/{item}/item-counterparts/attach', [ItemController::class, 'attachItemCounterparts'])->name('attachItemCounterparts');
        Route::get('items/{item}/sizes/attach', [ItemController::class, 'attachSizeForm'])->middleware('can:update,item')->name('attachSizeForm');
        Route::get('items/{item}/item-suppliers/create', [ItemController::class, 'itemSupplierCreate'])->middleware('can:update,item')->name('itemSupplierCreate');
        Route::get('items/{item}/modifiers/attach', [ItemController::class, 'attachModifierForm'])->middleware('can:update,item')->name('attachModifierForm');

        Route::post('items', [ItemController::class, 'store'])->middleware('can:create,' . Item::class)->name('store');
        Route::post('items/import', [ItemController::class, 'import'])->middleware('can:create,' . Item::class)->name('import');
        Route::post('items/import-beginning-inventory', [ItemController::class, 'importBeginningInventory'])->middleware('can:create,' . Item::class)->name('importBeginningInventory');

        Route::post('items/{item}/label', [ItemController::class, 'attachLabelStore'])->middleware('can:update,item')->name('attachLabelStore');
        Route::post('items/{item}/manufacturer', [ItemController::class, 'attachManufacturerStore'])->middleware('can:update,item')->name('attachManufacturerStore');
        Route::post('items/{item}/item-counterpart', [ItemController::class, 'attachItemCounterpartStore'])->middleware('can:update,item')->name('attachItemCounterpartStore');
        Route::post('items/{item}/size', [ItemController::class, 'attachSizeStore'])->middleware('can:update,item')->name('attachSizeStore');
        Route::post('items/{item}/modifier', [ItemController::class, 'attachModifierStore'])->middleware('can:update,item')->name('attachModifierStore');

        Route::put('items/{item}', [ItemController::class, 'update'])->middleware('can:update,item')->name('update');

        Route::delete('items/{item}', [ItemController::class, 'destroy'])->middleware('can:forceDelete,item')->name('destroy');
        Route::delete('items/{item}/label/{label}/detach', [ItemController::class, 'detachLabel'])->middleware('can:update,item')->name('detachLabel');
        Route::delete('items/{item}/manufacturer/{manufacturer}/detach', [ItemController::class, 'detachManufacturer'])->middleware('can:update,item')->name('detachManufacturer');
        Route::delete('items/{item}/item-counterpart/{itemCounterpart}/detach', [ItemController::class, 'detachItemCounterpart'])->middleware('can:update,item')->name('detachItemCounterpart');
        Route::delete('items/{item}/size/{size}/detach', [ItemController::class, 'detachSize'])->middleware('can:update,item')->name('detachSize');
        Route::delete('items/{item}/item-supplier/{supplierItem}', [ItemController::class, 'deleteItemSupplier'])->middleware('can:update,item')->name('deleteItemSupplier');
        Route::delete('items/{item}/modifier/{modifier}/detach', [ItemController::class, 'detachModifier'])->middleware('can:update,item')->name('detachModifier');
    });
});
