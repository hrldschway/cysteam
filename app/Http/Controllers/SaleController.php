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
		$now = Carbon::now();
        $currentMonth = $this->saleService->salesByDayOfWeek($now->year, $now->month);
        $lastMonth = $this->saleService->salesByDayOfWeek($now->subMonth()->year, $now->subMonth()->month);
        $last2Months = $this->saleService->salesByDayOfWeek($now->subMonths(2)->year, $now->subMonths(2)->month);
		// dd($lastMonth);

        return view('dashboard.sales_summary',compact('currentMonth','lastMonth','last2Months'));
    }
}
