<?php

namespace App\Console;

use App\Console\Commands\ItemExpiration;
use App\Console\Commands\LowStocksMonitoring;
use App\Console\Commands\RecurringExpenses;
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
        RecurringExpenses::class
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
        $schedule->command('expenses:recurring-expenses')->monthlyOn(1);
        $schedule->command('expenses:recurring-expenses')->monthlyOn(15);
        $schedule->command('expenses:recurring-expenses')->lastDayOfMonth();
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
