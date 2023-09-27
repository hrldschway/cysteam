<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\Accounting\ProfitAndLossService;

class AccountingReportController extends Controller
{
	protected $profitAndLossService;

    public function __construct(ProfitAndLossService $profitAndLossService)
	{
		$this->profitAndLossService = $profitAndLossService;
	}

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function monthlyReports()
    {
        return view('accounting_reports.profit_and_loss.monthly_reports');
    }

    public function dailyReports($monthYear)
    {
        return view('accounting_reports.profit_and_loss.daily_reports', compact('monthYear'));
    }

}
