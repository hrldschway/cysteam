<?php

namespace App\Http\Livewire\Accounting\ProfitAndLossStatement;

use App\Services\Accounting\ProfitAndLossService;
use Carbon\Carbon;
use Livewire\Component;

class DailyReports extends Component
{ 
    public $dailyReports;
    public $monthName;

    public function mount($monthName, ProfitAndLossService $profitAndLossService)
    {
        $this->monthName = $monthName;
        $month = date('Y-m-d', strtotime($monthName));
        $startDate = Carbon::parse($month)->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::parse($month)->endOfMonth()->format('Y-m-d');
        $this->dailyReports = $profitAndLossService->getDailyReport($startDate, $endDate);
    }

    public function render()
    {
        return view('livewire.accounting.profit-and-loss-statement.daily-reports');
    }
}
