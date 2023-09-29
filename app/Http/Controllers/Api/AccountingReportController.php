<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Accounting\ProfitAndLossService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AccountingReportController extends Controller
{
    public function profitAndLossYearlyReport(Request $request, ProfitAndLossService $profitAndLossService)
    {
        return response()->json($profitAndLossService->getYearToDateMonthlyReport($request->date));
    }

    public function profitAndLostMonthlyReport(Request $request, ProfitAndLossService $profitAndLossService)
    {
        $startDate = Carbon::create($request->year, $request->month, 1)->startOfMonth();
        $endDate = Carbon::create($request->year, $request->month, 1)->endOfMonth();
        return response()->json($profitAndLossService->getDailyReport($startDate, $endDate));
    }
}
