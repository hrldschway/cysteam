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
        $startDate = Carbon::today()->firstOfMonth();
        $endDate = Carbon::today();

        $firstDayofPreviousMonth = Carbon::now()->startOfMonth()->subMonthsNoOverflow()->toDateString();
        $lastMonthEndDate = Carbon::now();

        $labels = [];
        $data1 = [];
        $data2 = [];

        $loan = Loan::where('created_at', '>=', Carbon::parse($startDate)->format('Y-m-d'))
            ->where('created_at', '<=', Carbon::parse($endDate)->format('Y-m-d'))->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('d');
            });

        $loan2 = Loan::where('created_at', '>=', Carbon::parse($firstDayofPreviousMonth)->format('Y-m-d'))
            ->where('created_at', '<=', Carbon::parse($lastMonthEndDate)->format('Y-m-d'))->get()
            ->groupBy(function($date) {
                return Carbon::parse($date->created_at)->format('d');
            });

            while ($startDate->lte($endDate)) {
                $labels[] = $startDate->copy()->format('d');
                $startDate->addDay();
            }
    
            foreach ($labels as $label) {
                if (isset($loan[$label]) && $loan2[$label]) {
                    $data1[] = money($loan[$label]->sum('amount') ?? 0, 'PHP');
                    $data2[] = money($loan2[$label]->sum('amount') ?? 0, 'PHP');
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