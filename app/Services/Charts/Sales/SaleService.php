<?php

namespace App\Services\Charts\Sales;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SaleService
{
    public function salesByDayOfWeek($year, $month)
    {

		$daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
		$firstDayOfMonth = Carbon::create($year, $month, 1);
		$lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth();

		$result = DB::table('carts')
			->select(DB::raw("DAYNAME(carts.receipt_date) AS day, FORMAT(SUM(carts.total_sales), 2) AS sales"))
			->where('carts.receipt_date', '>=', $firstDayOfMonth)
			->where('carts.receipt_date', '<=', $lastDayOfMonth)
			->where('carts.state', 'Completed')
			->groupBy('day')
			->orderBy(DB::raw("FIELD(day, '".implode("', '", $daysOfWeek)."')"))
			->get();

		// Convert the result into a keyed array
		$salesByDayOfWeek = $result->pluck('sales', 'day')->toArray();

		// Fill in the missing days with zero sales
		$salesByDayOfWeek = array_merge(array_fill_keys($daysOfWeek, 0), $salesByDayOfWeek);

		// Reorder the array by the original day order
		$salesByDayOfWeek = array_replace(array_flip($daysOfWeek), $salesByDayOfWeek);

		// Return the result
		$monthName = Carbon::create(null, $month, null)->format('F');
		
        return [
			"result" => $salesByDayOfWeek,
			"month" => $monthName . ' ' . $year
		];
    }

	public function lastThreeMonthsSalesByMonth()
	{
		$results = DB::table('carts')
			->select(DB::raw("DATE_FORMAT(receipt_date, '%Y-%m') AS month, SUM(total_sales) AS sales"))
			->where('receipt_date', '>=', Carbon::now()->subMonths(3)->startOfMonth())
			->where('receipt_date', '<=', Carbon::now()->subMonths(0)->lastOfMonth())
			->where('carts.state', 'Completed')
			->groupBy('month')
			->orderBy('month', 'DESC')
			->get();

		foreach ($results as $result) {
			$date = Carbon::parse($result->month);
			$result->month = $date->isoFormat('MMMM YYYY');
		}

		return $results;
	}
}
