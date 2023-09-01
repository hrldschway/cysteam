<?php

namespace App\Http\Livewire\Accounting\CashFlow;

use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use App\Services\Accounting\CashflowStatementService;

class Index extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null],
        'beginningBalance' => ['except' => 0],
        'projectedSales' => ['except' => 0],
        'projectedExpenses' => ['except' => 0]
    ];

    public $startDateRange = null;
    public $endDateRange = null;
    public $beginningBalance = 0;
    public $projectedSales = 0;
    public $projectedExpenses = 0;
    public $hasCarts = true;
    public $hasAccountReceivables = true;
    public $hasCollectionTransactions = true;
    public $hasExpenses = true;
    public $hasPurchaseOrders = true;
    public $hasBadOrders = true;
    public $hasSalesReturns = true;
    public $hasInventoryWithdrawals = true;
    public $hasPayableTransactions = true;
    protected $cashflowStatementService;

    public function boot(CashflowStatementService $cashflowStatementService) 
    {
        $this->cashflowStatementService = $cashflowStatementService;
    }

    public function updatedBeginningBalance($value)
    {
        if (!is_numeric($value)) {
            $this->beginningBalance = 0;
        } else {
            $this->beginningBalance = $value;
        }
    }

    public function updatedProjectedSales($value)
    {
        if (!is_numeric($value)) {
            $this->beginningBalance = 0;
        } else {
            $this->beginningBalance = $value;
        }
    }

    public function updatedProjectedExpenses($value)
    {
        if (!is_numeric($value)) {
            $this->beginningBalance = 0;
        } else {
            $this->beginningBalance = $value;
        }
    }

    public function updatedStartDateRange($value)
    {
        $this->startDateRange = $value;
    }

    public function updatedEndDateRange($value)
    {
        $this->endDateRange = $value;
    }

    public function render()
    {
        $dates = $this->cashflowStatementService->getCashflowData(
            $this->startDateRange,
            $this->endDateRange,
            $this->beginningBalance,
            $this->projectedSales,
            $this->projectedExpenses,
            $this->hasCarts,
            $this->hasAccountReceivables,
            $this->hasCollectionTransactions,
            $this->hasExpenses,
            $this->hasPurchaseOrders,
            $this->hasBadOrders,
            $this->hasSalesReturns,
            $this->hasInventoryWithdrawals,
            $this->hasPayableTransactions
        );
        // dd($dates);

        return view('livewire.accounting.cash-flow.index', 
            compact('dates'));
    }
}
