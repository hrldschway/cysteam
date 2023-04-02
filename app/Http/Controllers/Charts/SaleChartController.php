<?php

namespace App\Http\Controllers\Charts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Charts\Sales\SaleService;

use Illuminate\Support\Carbon;

class SaleChartController extends Controller
{
	protected $saleService;

	public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function getSalesByDayOfWeek()
    {
        $now = Carbon::now();
		
        $currentMonth = $this->saleService->salesByDayOfWeek($now->year, $now->month);
        $lastMonth = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonth(1)->year, Carbon::now()->subMonth(1)->month);
		$last2Months = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonths(2)->year, Carbon::now()->subMonths(2)->month);
        $last3Months = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonths(3)->year, Carbon::now()->subMonths(3)->month);

        return [
            'currentMonth' => $currentMonth,
            'lastMonth' => $lastMonth,
            'last2Months' => $last2Months,
			'last3Months' => $last3Months,
        ];
    }

	public function getLastThreeMonthsSalesByMonth()
    {
        $result = $this->saleService->lastThreeMonthsSalesByMonth();
		return [
			"months" => $result->pluck('month'),
			"sales" => $result->pluck('sales')
		];
    }
}
