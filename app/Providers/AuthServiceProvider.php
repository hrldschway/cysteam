<?php

namespace App\Providers;

use App\Models\Barangay;
use App\Models\Booking;
use App\Models\Cart;
use App\Models\ChartOfAccount;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Debt;
use App\Models\EndingInventory;
use App\Models\Expense;
use App\Models\ExpiredInventory;
use App\Models\GeneralInventory;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\Lot;
use App\Models\Manufacturer;
use App\Models\Item;
use App\Models\Label;
use App\Models\Municipality;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\ReceiptEntry;
use App\Models\Section;
use App\Models\Shelve;
use App\Models\Size;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use App\Models\SupplierDiscount;
use App\Models\SupplierItem;
use App\Models\SupplierItemDiscount;
use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Waybill;
use App\Policies\BarangayPolicy;
use App\Policies\BookingPolicy;
use App\Policies\CartPolicy;
use App\Policies\ChartOfAccountPolicy;
use App\Policies\CustomerCategoryPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DebtPolicy;
use App\Policies\EndingInventoryPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\ExpiredInventoryPolicy;
use App\Policies\GeneralInventoryPolicy;
use App\Policies\InventoryAdjustmentPolicy;
use App\Policies\InventoryPolicy;
use App\Policies\ItemPolicy;
use App\Policies\LabelPolicy;
use App\Policies\LotPolicy;
use App\Policies\ManufacturerPolicy;
use App\Policies\MunicipalityPolicy;
use App\Policies\PackagePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PurchaseOrderItemPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\PurchaseRequestItemPolicy;
use App\Policies\PurchaseRequestPolicy;
use App\Policies\ReceiptEntryPolicy;
use App\Policies\SectionPolicy;
use App\Policies\ShelvePolicy;
use App\Policies\SizePolicy;
use App\Policies\StockAdjustmentPolicy;
use App\Policies\SupplierDiscountPolicy;
use App\Policies\SupplierItemDiscountPolicy;
use App\Policies\SupplierItemPolicy;
use App\Policies\SupplierPolicy;
use App\Policies\TruckingItemPolicy;
use App\Policies\TruckingPolicy;
use App\Policies\UserPolicy;
use App\Policies\WarehousePolicy;
use App\Policies\WaybillPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Barangay::class => BarangayPolicy::class,
        Booking::class => BookingPolicy::class,
        Cart::class => CartPolicy::class,
        ChartOfAccount::class => ChartOfAccountPolicy::class,
        Customer::class => CustomerPolicy::class,
        CustomerCategory::class => CustomerCategoryPolicy::class,
        Debt::class => DebtPolicy::class,
        EndingInventory::class => EndingInventoryPolicy::class,
        Expense::class => ExpensePolicy::class,
        ExpiredInventory::class => ExpiredInventoryPolicy::class,
        GeneralInventory::class => GeneralInventoryPolicy::class,
        Inventory::class => InventoryPolicy::class,
        InventoryAdjustment::class => InventoryAdjustmentPolicy::class,
        Item::class => ItemPolicy::class,
        Label::class => LabelPolicy::class,
        Lot::class => LotPolicy::class,
        Manufacturer::class => ManufacturerPolicy::class,
        Municipality::class => MunicipalityPolicy::class,
        Package::class => PackagePolicy::class,
        Payment::class => PaymentPolicy::class,
        PurchaseOrder::class => PurchaseOrderPolicy::class,
        PurchaseOrderItem::class => PurchaseOrderItemPolicy::class,
        PurchaseRequest::class => PurchaseRequestPolicy::class,
        PurchaseRequestItem::class => PurchaseRequestItemPolicy::class,
        ReceiptEntry::class => ReceiptEntryPolicy::class,
        Section::class => SectionPolicy::class,
        Shelve::class => ShelvePolicy::class,
        Size::class => SizePolicy::class,
        StockAdjustment::class => StockAdjustmentPolicy::class,
        Supplier::class => SupplierPolicy::class,
        SupplierDiscount::class => SupplierDiscountPolicy::class,
        SupplierItem::class => SupplierItemPolicy::class,
        SupplierItemDiscount::class => SupplierItemDiscountPolicy::class,
        Trucking::class => TruckingPolicy::class,
        TruckingItem::class => TruckingItemPolicy::class,
        User::class => UserPolicy::class,
        Warehouse::class => WarehousePolicy::class,
        Waybill::class => WaybillPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Passport::routes();

        Gate::before(function ($user, $ability) {
            if ($user->hasRole('Super Admin')) {
                return $user->hasRole('Super Admin') ? true : null;
            }
        });
    }
}
