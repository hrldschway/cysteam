<?php

namespace App\Http\Livewire\Accounting\ProfitAndLossStatement;

use App\Services\Accounting\ProfitAndLossService;
use Livewire\Component;

class MonthlyReports extends Component
{
    public $monthlyReports;

    public function boot(ProfitAndLossService $profitAndLossService)
    { 
        $date = now();
        $this->monthlyReports = $profitAndLossService->getYearToDateMonthlyReport($date);
    }

    public function render()
    {
        return view('livewire.accounting.profit-and-loss-statement.monthly-reports');
    }
}
