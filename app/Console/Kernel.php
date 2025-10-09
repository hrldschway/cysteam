<?php

namespace App\Console;

use App\Console\Commands\PurchaseOrder\CorrectSupplierItemAssignments;
use App\Console\Commands\FirestoreGetNotServedItems;
use App\Console\Commands\PurchaseOrder\GeneratePurchaseRequest;
use App\Console\Commands\ItemExpiration;
use App\Console\Commands\LowStocksMonitoring;
use App\Console\Commands\PurchaseOrder\RecalculatePurchaseOrderPayableAmounts;
use App\Console\Commands\PurchaseOrder\RecomputeDiscountedPrices;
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
    CorrectSupplierItemAssignments::class,
    GeneratePurchaseRequest::class,
    ItemExpiration::class,
    LowStocksMonitoring::class,
    RecalculatePurchaseOrderPayableAmounts::class,
    RecomputeDiscountedPrices::class
  ];

  /**
   * Define the application's command schedule.
   *
   * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
   * @return void
   */
  protected function schedule(Schedule $schedule)
  {
    //Todo: review these commands
    $schedule->command('stocks:low-stocks-monitoring')->twiceDaily(8, 16);
    $schedule->command('payables:payable-balance-maintenance')->dailyAt('01:00');
    $schedule->command('cart-item:update-cost')->everyTenMinutes();
    $schedule->command('wallet-transaction:update-remaining-amount')->dailyAt('04:00');
    $schedule->command('inventory:expiration')->daily();
    $schedule->command('item-ending-inventories:generate')->cron('00 19-22 * * *');
    $schedule->command(GeneratePurchaseRequest::class)->everyTwoMinutes();
    $schedule->command('accounting:process-accounting-transactions')->everyThirtyMinutes();
    $schedule->command('network-flow-operation:generate')->everyMinute();
    $schedule->command('reward:sync')->everyMinute();
    $schedule->command('subscription-payment:generate')->monthly();
    $schedule->command('subscription:deactivate')->monthlyOn(6);
    $schedule->command('loan-penalty:automate')->dailyAt('00:00');
    $schedule->command('popular-items:generate')->dailyAt('00:00');
    $schedule->command('loan:generate-interest')
      ->everyMinute()
      ->between('1:00', '3:00');

    if (env('APP_ENABLED') == 1) {
      // $schedule->command('prepare:items')->everyMinute();
      // $schedule->command('sync:items-to-firestore')->everyMinute();
      // $schedule->command('advance:item-inventory-movement')->dailyAt('02:00');
      $schedule->command(FirestoreGetNotServedItems::class)->everyFifteenMinutes();
      $schedule->command('sync:firestore')->everyMinute();
    }

    $schedule->command('database:backup')->dailyAt('12:00');
  }

  /**
   * Register the commands for the application.
   *
   * @return void
   */
  protected function commands()
  {
    $this->load(__DIR__ . '/Commands');

    require base_path('routes/console.php');
  }
}
