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
    protected $queryString = [
        'search' => ['except' => ''],
        'overviewDisplay' => ['except' => 'trimestral-customer-activities'],
        'sortField' => ['except' => 'name'],
        'weeklySortField' => ['except' => 'name'],
        'sortOrder' => ['except' => 'asc'],
    ];

    public $search;
    public $salesperson;
    public $overviewDisplay = 'trimestral-customer-activities';
    public $isLoading = false;
    public $sortField = 'name';
    public $weeklySortField = 'name';
    public $sortOrder = 'asc';
    public $currentYear, $currentMonth, $lastMonth, $last2Month, $last3Month;
    public $firstWeek, $secondWeek, $thirdWeek, $fourthWeek, $fifthWeek;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);

        $this->currentYear = date('Y');
        $this->currentMonth = Carbon::now()->startOfMonth()->format('Y-m');
        $this->lastMonth = Carbon::now()->startOfMonth()->subMonth()->format('Y-m');
        $this->last2Month  = Carbon::now()->startOfMonth()->subMonth(2)->format('Y-m');
        $this->last3Month  = Carbon::now()->startOfMonth()->subMonth(3)->format('Y-m');
        $this->getWeekNumbersOfMonth();
    }

    public function getWeekNumbersOfMonth()
    {
        $currentMonth = Carbon::now();
        $weeks = [];

        for ($day = 1; $day <= $currentMonth->daysInMonth; $day++) {
            $date = Carbon::createFromDate($currentMonth->year, $currentMonth->month, $day);
            $weekNumber = $date->weekOfYear;
            
            if (!in_array($weekNumber, $weeks)) {
                $weeks[] = $weekNumber;
            }
        }
        
        $this->firstWeek = $weeks[0];
        $this->secondWeek = $weeks[1];
        $this->thirdWeek = $weeks[2];
        $this->fourthWeek = $weeks[3];
        $this->fifthWeek = $weeks[4];
    }

    public function updatedOverviewDisplay($value)
    {
        switch ($value) {
            case 'trimestral-customer-activities':
                $this->dispatchBrowserEvent('trimestral-sorting-selects');
                $this->sortField = 'name';
                $this->weeklySortField = 'name';
                break;
            case 'weekly-customer-activities':
                $this->dispatchBrowserEvent('weekly-sorting-selects');
                $this->weeklySortField = 'name';
                $this->sortField = 'name';
                break;
        }

        return redirect()->route('salespersons.customersSalesComparison', [
                $this->salesperson->id, 
                'overviewDisplay' => $this->overviewDisplay,
                'sortOrder' => $this->sortOrder
            ]);
    }

    public function fetchData()
    {
        switch ($this->overviewDisplay) {
            case 'trimestral-customer-activities':
                $this->isLoading = true;
                $consolidatedCustomers = $this->getCustomerSalesByLastFourMonths(
                    $this->salesperson->id,
                    $this->sortField,
                    $this->sortOrder,
                    $this->search,
                    50
                );
                $this->isLoading = false;
                break;
            
            case 'weekly-customer-activities':
                $this->isLoading = true;
                $consolidatedCustomers = $this->getCustomerSalesByWeeksOfCurrentMonth(
                    $this->firstWeek,
                    $this->secondWeek,
                    $this->thirdWeek,
                    $this->fourthWeek,
                    $this->fifthWeek,
                    $this->salesperson->id,
                    $this->weeklySortField,
                    $this->sortOrder,
                    $this->search,
                    50
                );
                $this->isLoading = false;
                break;
        }

        return $consolidatedCustomers;
    }

    public function render()
    {
        $consolidatedCustomers = $this->fetchData();

        return view(
            'livewire.salespersons.analysis.customers-sales-comparison',
            compact('consolidatedCustomers')
        );
    }
}
