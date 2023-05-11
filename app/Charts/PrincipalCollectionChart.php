<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Enums\PaymentAmountType;
use App\Models\Payment;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\CollectionTransaction;

class PrincipalCollectionChart extends BaseChart
{
    public ?string $name = 'principal_collection_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {

		// $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
        // $endDate = Carbon::createFromFormat('Y-m-d', $request->end);

        // $collections =  CollectionTransaction::whereDate('due_date_at', '>=', $request->start)
		// 	->whereDate('due_date_at', '<=', $request->end)
		// 	->where('type', 'payment')
		// 	->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
		// 	->where('deleted_at', null)
		// 	->get()
		// 	->groupBy(function ($date) {
        //         return Carbon::parse($date->date)->format('M d Y');
        //     });

        $collections = Payment::where('payment_amount_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL);

        $startDate = Carbon::today();
        $endDate = Carbon::today();
        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $labels = [];
        $totalCollections = [];

        $collections = filterByDate($collections, 'date')->get()->groupBy(function ($date) {
                return Carbon::parse($date->date)->format('M d');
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
            ->dataset('Total Principal Collection', $totalCollections);
    }
}