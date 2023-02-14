<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\Loan;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanReleasedComparisonChart extends BaseChart
{
    public ?string $name = 'loan_released_comparison_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $thisMonth = Carbon::now()->month;
        $lastMonth = Carbon::now()->subMonth()->month;

        $thisMonthSales = Loan::whereMonth('created_at', $thisMonth)->sum('amount');
        $lastMonthSales = Loan::whereMonth('created_at', $lastMonth)->sum('amount');

        return Chartisan::build()
            ->labels(['Loan Released'])
            ->dataset('Last Month', [$lastMonthSales])
            ->dataset('This Month', [$thisMonthSales]);
    }
}