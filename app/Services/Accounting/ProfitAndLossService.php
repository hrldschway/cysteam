<?php

namespace App\Services\Accounting;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ProfitAndLossService
{
    public function getMonthlyReport($date)
    {
        // Convert the date to a Carbon instance
		$carbonDate = Carbon::parse($date);

		// Define the first and last day of the month
		$firstDayOfMonth = $carbonDate->copy()->startOfMonth();
		$lastDayOfMonth = $carbonDate->copy()->endOfMonth();
	
        // Get total sales for the month
        $totalSales = DB::table('carts')
            ->whereBetween('receipt_date', [$firstDayOfMonth, $lastDayOfMonth])
            ->where('state', 'Completed')
            ->sum('total_sales');
			
		$totalCost = DB::table('carts')
            ->whereBetween('receipt_date', [$firstDayOfMonth, $lastDayOfMonth])
            ->where('state', 'Completed')
            ->sum('cost_of_sales');

        // Get total expenses for the month
		$totalExpenses = DB::table('expenses')
						->whereBetween('expense_at', [$firstDayOfMonth, $lastDayOfMonth])
						->where('is_submitted', 1)
						->sum('expenses.amount');

        // Calculate net profit or loss
        $netProfitLoss = $totalSales - ($totalExpenses + $totalCost);

        // Return the results
        return [
            'total_sales' => (float)$totalSales,
            'total_expenses' => (float)$totalExpenses + $totalCost,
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
			$totalExpensesYear = $totalExpensesYear + (float)$netProfitLoss;
			$totalNetProfitLossYear = $totalNetProfitLossYear + (float)$netProfitLoss;
		}
	
		$monthlyReports['summary']['totalSalesYear'] = $totalSalesYear;
		$monthlyReports['summary']['totalExpensesYear'] = $totalExpensesYear;
		$monthlyReports['summary']['totalNetProfitLossYear'] = $totalNetProfitLossYear;
		
		return $monthlyReports;
	}

	public function getDailyReport($startDate, $endDate)
    {
        $startCarbonDate = Carbon::parse($startDate);
    	$endCarbonDate = Carbon::parse($endDate);

		$subquery = DB::table('cart_items')
			->select(
				'items.id',
				'items.name',
				'carts.receipt_date',
				DB::raw('SUM(cart_items.quantity) as quantity'),
				DB::raw('SUM(cart_items.quantity * cart_items.cost) as total_cost'),
				DB::raw('SUM(cart_items.quantity * cart_items.price) as total_sales'),
				DB::raw('SUM((cart_items.quantity * cart_items.price) - (cart_items.quantity * cart_items.cost)) as total_profit')
			)
			->join('items', 'items.id', '=', 'cart_items.item_id')
			->join('carts', 'carts.id', '=', 'cart_items.cart_id')
			->whereBetween(DB::raw('DATE(carts.receipt_date)'), [$startCarbonDate->toDateString(), $endCarbonDate->toDateString()])
			->where('cart_items.cost', '>', 0)
			->groupBy('items.id', 'items.name', 'carts.receipt_date');

		// Define the main query
		$cartSales = DB::table(DB::raw("({$subquery->toSql()}) as temp_table"))
			->mergeBindings($subquery)
			->select(
				DB::raw('SUM(total_cost) as total_cost'),
				DB::raw('SUM(total_sales) as total_sales'),
				DB::raw('SUM(total_profit) as total_profit'),
				DB::raw('DATE(receipt_date) as receipt_date')
			)
			->groupBy(DB::raw('DATE(receipt_date)'))
			->orderBy(DB::raw('DATE(receipt_date)'), 'ASC')
			->get()
			->keyBy('receipt_date');

			$expenses = DB::table('expenses')
			->select(
				DB::raw('SUM(amount) as total_expenses'),
				DB::raw('DATE(expense_at) as expense_at')
			)
			->whereBetween(DB::raw('DATE(expense_at)'), [$startCarbonDate->toDateString(), $endCarbonDate->toDateString()])
			->groupBy(DB::raw('DATE(expense_at)'))
			->having(DB::raw('SUM(amount)'), '>', 0) // Exclude results with total_expenses as 0
			->get()
			->keyBy('expense_at');
		
		// Create a collection of all dates in the month
		$datesOfRange = new Collection();

		for ($date = $startCarbonDate; $date->lte($endCarbonDate); $date->addDay()) {
			$formattedDate = $date->format('Y-m-d');
			$datesOfRange->put($formattedDate, (object)[
				'total_cost' => 0,
				'total_sales' => 0,
				'total_profit' => 0,
				'receipt_date' => $formattedDate,
			]);
		}

		// Merge the collection of dates with the cart sales
		$cartSales = $datesOfRange->merge($cartSales)->values();

		// Merge the $cartSales and $expenses collections
		$finalData = $cartSales->map(function ($item, $key) use ($expenses) {
			$expenseItem = $expenses->get($item->receipt_date);
			$item->total_expenses = $expenseItem ? $expenseItem->total_expenses : 0;
			$item->net_profit = $item->total_profit - $item->total_expenses;
			return $item;
		});


		return $finalData;
	}
}