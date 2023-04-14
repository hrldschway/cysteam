<?php

namespace App\Http\Livewire\ComparativeSales;

use App\Traits\CustomWithPagination;
use App\Traits\SalespersonAnalysisTrait;
use Carbon\Carbon;
use Livewire\Component;

class Items extends Component
{
    use CustomWithPagination, SalespersonAnalysisTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'overviewDisplay' => ['except' => 'trimestral-item-activities'],
        'selectedSupplier' => ['except' => 'All'],
        'sortField' => ['except' => 'name'],
        'sortOrder' => ['except' => 'asc']
    ];

    public $search;
    public $overviewDisplay = 'trimestral-item-activities';
    public $selectedSupplier = 'All';
    public $isLoading = false;
    public $sortField = 'name';
    public $sortOrder = 'asc';
    public $currentYear, $currentMonth, $lastMonth, $last2Month,
        $last3Month, $firstWeekOfMonth, $secondWeekOfMonth, 
        $thirdWeekOfMonth, $fourthWeekOfMonth, $fifthWeekOfMonth;

    public function mount()
    {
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
        
        $this->firstWeekOfMonth = $weeks[0];
        $this->secondWeekOfMonth = $weeks[1];
        $this->thirdWeekOfMonth = $weeks[2];
        $this->fourthWeekOfMonth = $weeks[3];
        $this->fifthWeekOfMonth = $weeks[4];
    }

    public function fetchData()
    {
        switch ($this->overviewDisplay) {
            case 'trimestral-item-activities':
                $this->isLoading = true;
                $consolidatedItems = $this->getItemSalesReportLastFourMonths(
                    null,
                    $this->selectedSupplier,
                    $this->sortField,
                    $this->sortOrder,
                    $this->search,
                    50
                );
                $this->isLoading = false;
                break;
            
            case 'weekly-item-activities':
                $this->isLoading = true;
                $consolidatedItems = $this->itemSalesByWeeksOfCurrentMonth(
                    $this->currentYear,
                    $this->currentMonth,
                    $this->firstWeekOfMonth,
                    $this->secondWeekOfMonth,
                    $this->thirdWeekOfMonth,
                    $this->fourthWeekOfMonth,
                    $this->fifthWeekOfMonth,
                    $this->selectedSupplier
                );
                $this->isLoading = false;
                break;
        }

        return $consolidatedItems;
    }

    public function render()
    {
        $consolidatedItems = $this->fetchData();

        return view('livewire.comparative-sales.items', 
            compact('consolidatedItems'));
    }
}
