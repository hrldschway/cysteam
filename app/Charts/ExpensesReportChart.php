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

        $charts = DB::table('chart_of_accounts')
                    ->selectRaw('chart_of_accounts.name, SUM(expense_distributions.amount) as amount')
                    ->join('expense_distributions', 'expense_distributions.chart_of_account_id', '=', 'chart_of_accounts.id')
                    ->join('expenses', 'expenses.id', '=', 'expense_distributions.expense_id')
                    ->whereDate('expenses.expense_at', '>=', $startDate)
                    ->whereDate('expenses.expense_at', '<=', $endDate)
                    ->groupBy('chart_of_accounts.name')
                    ->get();

        $labels = [];
        $data = [];

        foreach ($charts as $chart) {
            $labels[] = $chart->name;
            $data[] = $chart->amount;
        }

        return Chartisan::build()
            ->labels($labels)
            ->dataset('Amount ', $data);
    }
}
