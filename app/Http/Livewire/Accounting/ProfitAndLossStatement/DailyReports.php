<?php

namespace App\Http\Livewire\Accounting\ProfitAndLossStatement;

use App\Services\Accounting\ProfitAndLossService;
use Carbon\Carbon;
use Livewire\Component;

class DailyReports extends Component
{ 
    public $dailyReports;
    public $monthName;
    public $monthYear;

    public function mount($monthYear, ProfitAndLossService $profitAndLossService)
    {
        $this->monthYear = $monthYear;
        $this->monthName = Carbon::parse($monthYear)->format('F');

        $month = date('Y-m-d', strtotime($monthYear));
        $startDate = Carbon::parse($month)->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::parse($month)->endOfMonth()->format('Y-m-d');

        $this->dailyReports = $profitAndLossService->getDailyReport($startDate, $endDate);
    }

    public function previousMonth()
    {
        $prevMonth = Carbon::parse($this->monthYear)->subMonth()->format('FY');

        return redirect()->route('accounting.dailyReports', $prevMonth);
    }

    public function nextMonth()
    {
        $addMonth = Carbon::parse($this->monthYear)->addMonth()->format('FY');

        return redirect()->route('accounting.dailyReports', $addMonth);
    }

    public function render()
    {
        return view('livewire.accounting.profit-and-loss-statement.daily-reports');
    }
}
