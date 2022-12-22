<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\LoanState;
use App\Models\Loan;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InterestOutstandingOpenLoansChart extends BaseChart
{
    public ?string $name = 'interest_outstanding_open_loans_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $loans = Loan::where('state', LoanState::OPEN);

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $totalLoans = [];

        $loans = filterByDate($loans, 'created_at')->get()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($loans[$label]) && $loans[$label]) {
                $totalLoans[] = money($loans[$label]->sum('total_interest') ?? 0, 'PHP');
            } else {
                $totalLoans[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total Loan Released', $totalLoans);
    }
}