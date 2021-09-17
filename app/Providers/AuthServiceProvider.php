<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Manufacturer;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Shelve;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use App\Models\Waybill;
use App\Policies\CartPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\InventoryPolicy;
use App\Policies\ItemPolicy;
use App\Policies\LotPolicy;
use App\Policies\ManufacturerPolicy;
use App\Policies\PurchaseOrderPolicy;
use App\Policies\PurchaseRequestPolicy;
use App\Policies\ShelvePolicy;
use App\Policies\StockAdjustmentPolicy;
use App\Policies\SupplierPolicy;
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
        Cart::class => CartPolicy::class,
        Customer::class => CustomerPolicy::class,
        Expense::class => ExpensePolicy::class,
        Inventory::class => InventoryPolicy::class,
        Lot::class => LotPolicy::class,
        Manufacturer::class => ManufacturerPolicy::class,
        Item::class => ItemPolicy::class,
        PurchaseOrder::class => PurchaseOrderPolicy::class,
        PurchaseRequest::class => PurchaseRequestPolicy::class,
        Shelve::class => ShelvePolicy::class,
        StockAdjustment::class => StockAdjustmentPolicy::class,
        Supplier::class => SupplierPolicy::class,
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
