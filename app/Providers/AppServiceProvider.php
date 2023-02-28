<?php

namespace App\Providers;

use App\Enums\CartPaymentType;
use App\Enums\PurchaseOrderItemState;
use App\Enums\StockAdjustmentTransaction;
use App\Enums\UserRole;
use App\Models\AccountTitle;
use App\Models\AppDiscount;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Item;
use App\Models\Label;
use App\Models\Deduction;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Debt;
use App\Models\ExpenseDistribution;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use App\Models\Modifier;
use App\Models\ModifierItem;
use App\Models\PurchaseRequestItem;
use App\Models\Reason;
use App\Models\ReceiptEntryInventory;
use App\Models\ServiceCharge;
use App\Models\Supplier;
use App\Models\SupplierItem;
use App\Models\Table;
use App\Models\User;
use App\Models\Variant;
use App\Observers\AccountTitleObserver;
use App\Observers\AppDiscountObserver;
use App\Observers\CartObserver;
use App\Observers\CategoryObserver;
use App\Observers\ItemObserver;
use App\Observers\VariantObserver;
use App\Observers\CustomerObserver;
use App\Observers\DeductionObserver;
use App\Observers\DebtObserver;
use App\Observers\ExpenseDistributionObserver;
use App\Observers\ItemIngredientObserver;
use App\Observers\ItemVariantObserver;
use App\Observers\ModifierItemObserver;
use App\Observers\ModifierObserver;
use App\Observers\PaymentObserver;
use App\Observers\PurchaseRequestItemObserver;
use App\Observers\ReasonObserver;
use App\Observers\ReceiptEntryInventoryObserver;
use App\Observers\ServiceChargeObserver;
use App\Observers\SupplierItemObserver;
use App\Observers\SupplierObserver;
use App\Observers\TableObserver;
use App\Observers\UserObserver;
use ConsoleTVs\Charts\Registrar as Charts;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Image;
use Optix\Media\Facades\Conversion;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(Charts $charts)
    {
        Conversion::register('thumbnail', function (Image $image) {
            return $image->fit(150, 150);
        });

        Validator::extend('image64', function ($attribute, $value, $parameters, $validator) {
            $dataImageCount = count(explode(':', substr($value, 0, strpos($value, ';'))));
            if ($dataImageCount > 1) {
                $type = explode('/', explode(':', substr($value, 0, strpos($value, ';')))[1])[1];
                $isData = strtok(substr($value, 0, strpos($value, ';')), ':') == 'data';
                if (in_array($type, $parameters) && $isData) return true;
            }
            return false;
        });

        Validator::replacer('image64', function ($message, $attribute, $rule, $parameters) {
            return str_replace(':values', join(",", $parameters), $message);
        });

        Blade::if('route', function ($routes) {
            if (is_array($routes)) {
                foreach ($routes as $route) {
                    if (Str::is($route, Route::currentRouteName()) === true) return true;
                }
            }
            return Str::is($routes, Route::currentRouteName());
        });

        Collection::macro('paginate', function ($perPage, $total = null, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

            return new LengthAwarePaginator(
                $this->forPage($page, $perPage),
                $total ?: $this->count(),
                $perPage,
                $page,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });

        Schema::defaultStringLength(191);

        Paginator::useBootstrap();

        $charts->register([
            \App\Charts\SalesChart::class,
            \App\Charts\ApiSalesAndCostChart::class,
            \App\Charts\ModeOfPaymentChart::class,
            \App\Charts\TermsChart::class,
            \App\Charts\CustomerCategoryChart::class,
            \App\Charts\CustomerAddressChart::class,
            \App\Charts\SalesByMunicipality::class,
            \App\Charts\SalesBySalespersonChart::class,
            \App\Charts\SalesByPrincipalChart::class,
            \App\Charts\SalesByChannelChart::class,
            \App\Charts\SalesByAreaChart::class,
            \App\Charts\ExpensesReportChart::class,
            \App\Charts\CategoryChart::class,
            \App\Charts\SectionChart::class,
            \App\Charts\BookingComparisonChart::class,
            \App\Charts\BrandChart::class,
            \App\Charts\EmployeeExpenseChart::class,
            \App\Charts\SalesByAreaOfSupplier::class,
            \App\Charts\SalesByChannelOfSupplier::class,
            \App\Charts\SalesChartComparison::class,
            \App\Charts\CompanyShareChart::class,
            \App\Charts\SalesByPaymentMethod::class,
            \App\Charts\SalesPerItemType::class,
            \App\Charts\PurchaseRequestChart::class,
            \App\Charts\PurchaseOrderChart::class,
            \App\Charts\LoansReleaseChart::class,
            \App\Charts\LoanCollectionChart::class,
            \App\Charts\InterestOutstandingOpenLoansChart::class,
            \App\Charts\PrincipalOutstandigOpenLoansChart::class,
            \App\Charts\TotalOustandingOpenLoansChart::class,
            \App\Charts\LoanReleasedVsCollectionChart::class,
            \App\Charts\LoanReleasedComparisonChart::class,
            \App\Charts\LoanPenaltyChart::class,
            \App\Charts\SalesBySalesperson::class,
            \App\Charts\InterestCollectionChart::class,
            \App\Charts\PrincipalCollectionChart::class,
            \App\Charts\VatCollection::class,
            \App\Charts\PenaltyCollectionChart::class
        ]);

        view()->share('stockAdjustmentTransactions', array_merge(['ALL' => 'All'], collect(StockAdjustmentTransaction::getKeys())->combine(StockAdjustmentTransaction::getValues())->toArray()));

        view()->share('purchaseOrderItemStates', array_merge(['ALL' => 'All'], collect(PurchaseOrderItemState::getKeys())->combine(PurchaseOrderItemState::getValues())->toArray()));

        view()->share('userRoles', array_merge(['ALL' => 'All'], collect(UserRole::getKeys())->combine(UserRole::getValues())->toArray()));

        view()->share('labels', (Schema::hasTable('labels') ? collect(['ALL' => 'All'])->merge(Label::all('id', 'name')->sortBy('id')->pluck('name', 'id')) : ['ALL' => 'All']));

        view()->share('paginatedLabels', (Schema::hasTable('labels') ? collect(['ALL' => 'All'])->merge(Label::all('id', 'name')->sortBy('id')->pluck('name', 'id'))->paginate(10, null, null, 'labelsPage') : ['ALL' => 'All']));

        view()->share('cartPaymentTypes', array_combine(CartPaymentType::getKeys(), CartPaymentType::getValues()));

        AccountTitle::observe(AccountTitleObserver::class);
        AppDiscount::observe(AppDiscountObserver::class);
        Cart::observe(CartObserver::class);
        Category::observe(CategoryObserver::class);
        Customer::observe(CustomerObserver::class);
        Debt::observe(DebtObserver::class);
        Deduction::observe(DeductionObserver::class);
        ExpenseDistribution::observe(ExpenseDistributionObserver::class);
        Item::observe(ItemObserver::class);
        ItemIngredient::observe(ItemIngredientObserver::class);
        ItemVariant::observe(ItemVariantObserver::class);
        Modifier::observe(ModifierObserver::class);
        ModifierItem::observe(ModifierItemObserver::class);
        Payment::observe(PaymentObserver::class);
        PurchaseRequestItem::observe(PurchaseRequestItemObserver::class);
        Reason::observe(ReasonObserver::class);
        ReceiptEntryInventory::observe(ReceiptEntryInventoryObserver::class);
        Supplier::observe(SupplierObserver::class);
        SupplierItem::observe(SupplierItemObserver::class);
        Table::observe(TableObserver::class);
        User::observe(UserObserver::class);
        Variant::observe(VariantObserver::class);
        ServiceCharge::observe(ServiceChargeObserver::class);
    }
}
