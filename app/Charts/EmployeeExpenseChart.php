<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\Expense;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeExpenseChart extends BaseChart
{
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

        $employees = DB::table('employees')
                        ->selectRaw('employees.first_name, employees.last_name, SUM(expenses.amount) as total_expenses')
                        ->join('expenses', 'expenses.employee_id', '=', 'employees.id')
                        ->whereDate('expenses.expense_at', '>=', $startDate) 
                        ->whereDate('expenses.expense_at', '<=', $endDate)
                        ->groupBy('employees.first_name', 'employees.last_name')->get();


        $labels = [];
        $data = [];

        foreach($employees as $employee) {
            $labels[] = $employee->first_name . ' ' . $employee->last_name;
            $data[] = $employee->total_expenses;
        }
        
        return Chartisan::build()
            ->labels($labels)
            ->dataset('Employee Total Expenses', $data);
    }
}