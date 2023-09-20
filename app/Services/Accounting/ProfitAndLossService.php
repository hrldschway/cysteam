<?php

namespace App\Services\Accounting;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProfitAndLossService
{
    public function getMonthlyReport($date)
    {
        // Convert the date to a Carbon instance
        $carbonDate = Carbon::parse($date);
        
        // Define the first and last day of the month
        $firstDayOfMonth = $carbonDate->copy()->startOfMonth()->toDateString();
        $lastDayOfMonth = $carbonDate->copy()->endOfMonth()->toDateString();

        // Get total sales for the month
        $totalSales = DB::table('carts')
            ->whereBetween('receipt_date', [$firstDayOfMonth, $lastDayOfMonth])
            ->where('state', 'Completed')
            ->sum('total_sales');

        // Get total expenses for the month
        $totalExpenses = DB::table('payable_transactions')
            ->whereBetween('due_date_at', [$firstDayOfMonth, $lastDayOfMonth])
            ->whereNull('deleted_at')
            ->where('type', 'payment')
            ->sum('amount');

        // Calculate net profit or loss
        $netProfitLoss = $totalSales - $totalExpenses;

        // Return the results
        return [
            'total_sales' => $totalSales,
            'total_expenses' => $totalExpenses,
            'net_profit_loss' => $netProfitLoss,
        ];
    }
}