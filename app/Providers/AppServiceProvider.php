<?php

namespace App\Providers;

use App\Enums\CartPaymentType;
use App\Enums\PurchaseRequestState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
use App\Enums\StockAdjustmentTransaction;
use App\Enums\UserRole;
use App\Models\Label;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
    public function boot()
    {
        /**
         * Paginate a standard Laravel Collection.
         *
         * @param int $perPage
         * @param int $total
         * @param int $page
         * @param string $pageName
         * @return array
         */
        Collection::macro('paginate', function($perPage, $total = null, $page = null, $pageName = 'page') {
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

        view()->share('purchaseRequestStates', array_merge(['ALL' => 'All'], collect(PurchaseRequestState::getKeys())->combine(PurchaseRequestState::getValues())->toArray()));

        view()->share('purchaseOrderStates', array_merge(['ALL' => 'All'], collect(PurchaseOrderState::getKeys())->combine(PurchaseOrderState::getValues())->toArray()));

        view()->share('stockAdjustmentTransactions', array_merge(['ALL' => 'All'], collect(StockAdjustmentTransaction::getKeys())->combine(StockAdjustmentTransaction::getValues())->toArray()));

        view()->share('purchaseOrderItemStates', array_merge(['ALL' => 'All'], collect(PurchaseOrderItemState::getKeys())->combine(PurchaseOrderItemState::getValues())->toArray()));

        view()->share('userRoles', array_merge(['ALL' => 'All'], collect(UserRole::getKeys())->combine(UserRole::getValues())->toArray()));

        view()->share('labels', (Schema::hasTable('labels') ? collect(['ALL' => 'All'])->merge(Label::all('id', 'name')->sortBy('id')->pluck('name', 'id')) : ['ALL' => 'All']));

        view()->share('paginatedLabels', (Schema::hasTable('labels') ? collect(['ALL' => 'All'])->merge(Label::all('id', 'name')->sortBy('id')->pluck('name', 'id'))->paginate(10, null, null, 'labelsPage') : ['ALL' => 'All']));

        view()->share('cartPaymentTypes', collect(CartPaymentType::getKeys())->combine(CartPaymentType::getValues())->toArray());

    }
}
