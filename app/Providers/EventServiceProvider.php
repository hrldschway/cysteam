<?php

namespace App\Providers;

use App\Events\CartItems\ItemAdjustment;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Listeners\CartItems\ApplyItemAdjustment;
use App\Listeners\Items\GenerateItemHistory;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        ItemAdjustment::class => [
            ApplyItemAdjustment::class,
        ],
        ItemHistoryWasGenerated::class => [
            GenerateItemHistory::class,
        ]
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
    }
}
