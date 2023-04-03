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
        'overviewDisplay' => ['except' => 'trimestral-customer-activities'],
        'sortField' => ['except' => 'name'],
        'sortOrder' => ['except' => 'asc'],
    ];

    public $search;
    public $salesperson;
    public $overviewDisplay = 'trimestral-customer-activities';
    public $isLoading = false;
    public $sortField = 'name';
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

    public function updatedOverviewDisplay()
    {
        $this->dispatchBrowserEvent('render-sorting-selects');
    }

    public function fetchData()
    {
        switch ($this->overviewDisplay) {
            case 'trimestral-customer-activities':
                $this->isLoading = true;
                $consolidatedCustomers = $this->getCustomersSalesBySalesperson(
                    $this->salesperson->id,
                    $this->sortField,
                    $this->sortOrder,
                    $this->search,
                    null
                );
                $this->isLoading = false;
                break;
            
            case 'weekly-customer-activities':
                $this->isLoading = true;
                $consolidatedCustomers = $this->weeksOfCurrentMonth(
                    $this->currentYear, 
                    $this->currentMonth,
                    $this->firstWeek,
                    $this->secondWeek,
                    $this->thirdWeek,
                    $this->fourthWeek,
                    $this->fifthWeek,
                    $this->salesperson->id,
                    false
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
