<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use ConsoleTVs\Charts\Registrar as Charts;
use App\Charts\SavingsGrowthChart;
use App\Charts\MonthlyDepositsChart;
use App\Charts\MonthlyYearComparison;

class ChartServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(Charts $charts): void
    {
        $charts->register([
            SavingsGrowthChart::class,
            MonthlyDepositsChart::class,
            MonthlyYearComparison::class,
        ]);
    }
}
