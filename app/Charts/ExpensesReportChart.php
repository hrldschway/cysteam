<?php

declare(strict_types = 1);

namespace App\Charts;

use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpensesReportChart extends BaseChart
{
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $start = now();
        $end = now();

        if (!$request->start && !$request->end) {
            $startDate = Carbon::parse($start)->format('Y-m-d');
            $endDate = Carbon::parse($end)->format('Y-m-d');
        }

        if ($request->start && $request->end) {
            $startDate = Carbon::createFromFormat('Y-m-d', $request->start);
            $endDate = Carbon::createFromFormat('Y-m-d', $request->end);
        }

        $expenses = DB::table('expenses')
                        ->selectRaw('expense_category, SUM(amount) as amount')
                        ->whereDate('date_expense', '>=', $startDate)
                        ->whereDate('date_expense', '<=', $endDate)
                        ->groupBy('expense_category')
                        ->get();

        $labels = [];
        $data = [];

        foreach ($expenses as $expense) {
            $labels[] = $expense->expense_category;
            $data[] = $expense->amount;
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Amount ', $data);
    }
}