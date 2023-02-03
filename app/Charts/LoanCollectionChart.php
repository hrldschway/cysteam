<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\CollectionTransaction;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LoanCollectionChart extends BaseChart
{
    public ?string $name = 'loan_collection_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $collections = CollectionTransaction::where('source_type', 'App\Models\Payment')->whereHas('loan');

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $totalCollections = [];

        $collections = filterByDate($collections, 'created_at')->get()->groupBy(function ($date) {
                return Carbon::parse($date->created_at)->format('M d');
            });

        while ($startDate->lte($endDate)) {
            $labels[] = $startDate->copy()->format('M d');
            $startDate->addDay();
        }

        foreach ($labels as $label) {
            if (isset($collections[$label]) && $collections[$label]) {
                $totalCollections[] = money($collections[$label]->sum('amount') ?? 0, 'PHP');
            } else {
                $totalCollections[] = money(0, 'PHP');
            }
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Total Loan Collection', $totalCollections);
    }
}