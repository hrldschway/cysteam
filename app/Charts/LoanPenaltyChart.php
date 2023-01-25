<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\LoanPenalty;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanPenaltyChart extends BaseChart
{
    public ?string $name = 'loan_penalty_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $penalties = LoanPenalty::query();

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $totalPenalty = [];

        $penalties = filterByDate($penalties, 'created_at')->get()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($penalties[$label]) && $penalties[$label]) {
                $totalPenalty[] = money($penalties[$label]->sum('amount') ?? 0, 'PHP');
            } else {
                $totalPenalty[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total Loan Penalty', $totalPenalty);
    }
}