<?php

namespace App\Console;

use App\Console\Commands\ItemExpiration;
use App\Console\Commands\LowStocksMonitoring;
use App\Console\Commands\FirebaseItemJob;
use App\Console\Commands\FirebaseCustomerJob;
use App\Console\Commands\FirebaseCategoryob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        ItemExpiration::class,
        LowStocksMonitoring::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('stocks:low-stocks-monitoring')->twiceDaily(8, 16);
        $schedule->command('inventory:expiration')->daily();
        $schedule->command('item-ending-inventories:generate')->cron('00 19-22 * * *');

		if (env('APP_ENABLED') == 1)
		{
			$schedule->command('firebase:app-items')->everyMinute();
			$schedule->command('firebase:app-categories')->everyMinute();
			$schedule->command('firebase:app-items')->everyMinute();
		}
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
