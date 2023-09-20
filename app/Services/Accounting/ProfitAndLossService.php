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
						->join('disbursements', 'payable_transactions.id', '=', 'disbursements.payable_transaction_id')
						->whereBetween('disbursements.disburse_at', [$firstDayOfMonth, $lastDayOfMonth])
						->whereNull('payable_transactions.deleted_at')
						->sum('payable_transactions.amount');

        // Calculate net profit or loss
        $netProfitLoss = $totalSales - $totalExpenses;

        // Return the results
        return [
            'total_sales' => (float)$totalSales,
            'total_expenses' => (float)$totalExpenses,
            'net_profit_loss' => (float)$netProfitLoss,
        ];
    }

	public function getYearToDateMonthlyReport($date)
	{
		// Convert the date to a Carbon instance
		$carbonDate = Carbon::parse($date);

		// Define the first day of the year
		$firstDayOfYear = $carbonDate->copy()->startOfYear();
	
		$monthlyReports = [];
		$totalSalesYear = 0;
		$totalExpensesYear = 0;
		$totalNetProfitLossYear = 0;
		for ($month = 1; $month <= 12; $month++) {
			// Initialize the report values to zero
			$totalSales = 0;
			$totalExpenses = 0;
			$netProfitLoss = 0;
	
			// Set the Carbon instance to the first day of the current month of iteration
			$firstDayOfMonth = $firstDayOfYear->copy()->addMonths($month - 1)->startOfMonth();
			$lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth();
	
			$firstDayOfMonthString = $firstDayOfMonth->toDateString();
			$lastDayOfMonthString = $lastDayOfMonth->toDateString();
	
			// Only run the queries for months that are in the past or current month up to the specified date
			if ($firstDayOfMonth->lte($carbonDate)) {
				// Get total sales for the month
				$totalSales = DB::table('carts')
					->whereBetween('receipt_date', [$firstDayOfMonthString, $lastDayOfMonthString])
					->where('state', 'Completed')
					->sum('total_sales');
	
				// Get total expenses for the month
				$totalExpenses = DB::table('payable_transactions')
							->join('disbursements', 'payable_transactions.id', '=', 'disbursements.payable_transaction_id')
							->whereBetween('disbursements.disburse_at', [$firstDayOfMonthString, $lastDayOfMonthString])
							->whereNull('payable_transactions.deleted_at')
							->sum('payable_transactions.amount');
	
				// Calculate net profit or loss
				$netProfitLoss = $totalSales - $totalExpenses;
			}
	
			// Store the monthly report in the array
			$monthlyReports['monthly'][] = [
				'month' => $firstDayOfMonth->format('F'),
				'total_sales' => (float)$totalSales,
				'total_expenses' => (float)$totalExpenses,
				'net_profit_loss' => (float)$netProfitLoss,
			];

			$totalSalesYear = $totalSalesYear + (float)$totalSales;
			$totalExpensesYear = $totalExpensesYear + (float)$totalExpenses;
			$totalNetProfitLossYear = $totalNetProfitLossYear + (float)$netProfitLoss;
		}
	
		$monthlyReports['summary']['totalSalesYear'] = $totalSalesYear;
		$monthlyReports['summary']['totalExpensesYear'] = $totalExpensesYear;
		$monthlyReports['summary']['totalNetProfitLossYear'] = $totalNetProfitLossYear;
		
		return $monthlyReports;
	}
}