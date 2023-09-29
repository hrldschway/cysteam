<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Accounting\ProfitAndLossService;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function profitAndLossMonthlyReports(Request $request, ProfitAndLossService $profitAndLossService)
    {
        return response()->json($profitAndLossService->getYearToDateMonthlyReport($request->date));
    }
}
