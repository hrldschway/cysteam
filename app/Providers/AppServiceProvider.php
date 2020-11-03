<?php

namespace App\Providers;

use App\Enums\PurchaseRequestState;
use App\Enums\PurchaseOrderState;
use App\Enums\PurchaseOrderItemState;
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
        Schema::defaultStringLength(191);

        Paginator::useBootstrap();

        view()->share('purchaseRequestStates', array_merge(['ALL' => 'All'], collect(PurchaseRequestState::getKeys())->combine(PurchaseRequestState::getValues())->toArray()));
        
        view()->share('purchaseOrderStates', array_merge(['ALL' => 'All'], collect(PurchaseOrderState::getKeys())->combine(PurchaseOrderState::getValues())->toArray()));

        view()->share('purchaseOrderItemStates', array_merge(['ALL' => 'All'], collect(PurchaseOrderItemState::getKeys())->combine(PurchaseOrderItemState::getValues())->toArray()));
    }
}
