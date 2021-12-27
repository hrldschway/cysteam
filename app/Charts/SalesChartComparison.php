<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\CartState;
use App\Models\Cart;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SalesChartComparison extends BaseChart
{
    public ?string $name = 'sales_chart_comparison';
    
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $startDate = Carbon::today()->firstOfMonth();
        $endDate = Carbon::today();

        $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonthsNoOverflow()->toDateString();
        $lastMonthEndDate = Carbon::now();


        $labels = [];
        $data1 = [];
        $data2 = [];

        $carts = Cart::where('receipt_date', '>=', Carbon::parse($startDate)->format('Y-m-d'))
            ->where('receipt_date', '<=', Carbon::parse($endDate)->format('Y-m-d'))
            ->where('state', CartState::COMPLETED)->get()
            ->groupBy(function($date) {
                    return Carbon::parse($date->receipt_date)->format('d');
                });
                
        $carts2 = Cart::where('receipt_date', '>=', Carbon::parse($firstDayofPreviousMonth)->format('Y-m-d'))
            ->where('receipt_date', '<=', Carbon::parse($lastMonthEndDate)->format('Y-m-d'))
            ->where('state', CartState::COMPLETED)->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->receipt_date)->format('d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($carts[$label]) && $carts2[$label]) {
                $data1[] = money($carts[$label]->sum('total_sales') ?? 0, 'PHP');
                $data2[] = money($carts2[$label]->sum('total_sales') ?? 0, 'PHP');
            } else {
                $data1[] = money(0, 'PHP');
                $data2[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('This Month', $data1)
            ->dataset('Last Month', $data2);
    }
}