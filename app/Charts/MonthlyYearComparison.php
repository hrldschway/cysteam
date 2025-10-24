<?php

declare(strict_types=1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class MonthlyYearComparison extends BaseChart
{
    /**
     * Determines the chart name to be used on the
     * route. If null, the name will be a snake_case
     * version of the class name.
     */
    public ?string $name = 'monthly_year_comparison';

    /**
     * Determines the middlewares that will be applied
     * to the chart endpoint.
     */
    public ?array $middlewares = ['auth'];

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $currentYear = Carbon::now()->year;
        $previousYear = $currentYear - 1;

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $currentYearData = [];
        $previousYearData = [];

        // Get data for each month
        for ($month = 1; $month <= 12; $month++) {
            // Current year data
            $currentYearSales = Cart::whereYear('receipt_date', $currentYear)
                ->whereMonth('receipt_date', $month)
                ->where('state', CartState::COMPLETED)
                ->sum('total_sales');
            
            $currentYearData[] = money($currentYearSales ?? 0, 'PHP');

            // Previous year data
            $previousYearSales = Cart::whereYear('receipt_date', $previousYear)
                ->whereMonth('receipt_date', $month)
                ->where('state', CartState::COMPLETED)
                ->sum('total_sales');
            
            $previousYearData[] = money($previousYearSales ?? 0, 'PHP');
        }

        return Chartisan::build()
            ->labels($months)
            ->dataset((string) $currentYear, $currentYearData)
            ->dataset((string) $previousYear, $previousYearData);
    }
}
