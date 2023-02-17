<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanReleasedVsCollectionChart extends BaseChart
{
    public ?string $name = 'loan_released_vs_collections_chart';

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $loans = Loan::query();

        $collections = CollectionTransaction::whereHas('loan')->where('source_type', 'App\Models\Payment');

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $totalReleased = [];
        $totalCollections = [];

        $loans = filterByDate($loans, 'created_at')->get()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('M d');
            });

        $collections = filterByDate($collections, 'created_at')->get()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($loans[$label]) && $loans[$label]) {
                $totalReleased[] = money($loans[$label]->sum('amount') ?? 0, 'PHP');
                $totalCollections[] = money($collections[$label]->sum('amount') ?? 0, 'PHP');
            } else {
                $totalReleased[] = money(0, 'PHP');
                $totalCollections[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Released', $totalReleased)
            ->dataset('Collections', $totalCollections);
    }
}