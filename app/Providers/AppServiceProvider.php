<?php

namespace App\Providers;

use App\Enums\PurchaseRequestState;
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

        view()->share('APPROVED', PurchaseRequestState::APPROVED());

        view()->share('IN_PROGRESS', PurchaseRequestState::IN_PROGRESS());

        view()->share('REJECTED', PurchaseRequestState::REJECTED());

        view()->share('REVIEW', PurchaseRequestState::REVIEW());
    }
}
