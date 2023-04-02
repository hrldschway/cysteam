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
        $lastMonth = $this->saleService->salesByDayOfWeek($now->subMonth()->year, $now->subMonth()->month);
        $last2Months = $this->saleService->salesByDayOfWeek($now->subMonths(2)->year, $now->subMonths(2)->month);

        return [
            'currentMonth' => $currentMonth,
            'lastMonth' => $lastMonth,
            'last2Months' => $last2Months,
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
