<?php

namespace App\Http\Livewire\Salespersons\Analysis;

use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use App\Traits\SalespersonAnalysisTrait;
use Illuminate\Support\Carbon;
use Livewire\Component;

class CustomersSalesComparison extends Component
{
    use CustomWithPagination, SalespersonAnalysisTrait;

    protected $paginationTheme = 'bootstrap';

    public $salesperson;
    public $currentYear, $currentMonth, $lastMonth, $last2Month ;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);

        $this->currentYear = date('Y');
        $this->currentMonth = Carbon::now()->startOfMonth()->format('Y-m');
        $this->lastMonth = Carbon::now()->startOfMonth()->subMonth()->format('Y-m');
        $this->last2Month  = Carbon::now()->startOfMonth()->subMonth(2)->format('Y-m');
    }

    public function render()
    {
        $consolidatedCustomers = $this->customersSalesComparison(
            $this->currentYear, 
            $this->currentMonth,
            $this->lastMonth,
            $this->last2Month,
            $this->salesperson->id
        );

        return view(
            'livewire.salespersons.analysis.customers-sales-comparison',
            compact('consolidatedCustomers')
        );
    }
}
