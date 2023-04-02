<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Charts\Sales\SaleService;

use Illuminate\Support\Carbon;

class SaleController extends Controller
{
	protected $saleService;

	public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

    public function salesSummary()
    {
        $currentMonth = $this->saleService->salesByDayOfWeek(Carbon::now()->year, Carbon::now()->month);
        $lastMonth = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonth(1)->year, Carbon::now()->subMonth(1)->month);
		$last2Months = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonths(2)->year, Carbon::now()->subMonths(2)->month);
        $last3Months = $this->saleService->salesByDayOfWeek(Carbon::now()->subMonths(3)->year, Carbon::now()->subMonths(3)->month);

        return view('dashboard.sales_summary',compact('currentMonth','lastMonth','last2Months','last3Months'));
    }
}
