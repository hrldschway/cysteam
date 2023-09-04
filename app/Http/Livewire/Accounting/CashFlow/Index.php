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
    public $hasCarts = false;
    public $hasAccountReceivables = false;
    public $hasCollectionTransactions = false;
    public $hasAdvanceCashInProjections = false;
    public $hasExpenses = false;
    public $hasPurchaseOrders = false;
    public $hasBadOrders = false;
    public $hasSalesReturns = false;
    public $hasInventoryWithdrawals = false;
    public $hasPayableTransactions = false;
    public $hasReleasedLoans = false;
    public $hasForReleaseLoans = false;
    public $hasAdvanceCashOutProjections = false;
    public $hasProjectedSalesDepletedInventory = false;
    public $daysForProjectedSales = 1;
    public $hasProjectedInventoryWithdrawalCreditMemo = false;
    public $hasProjectedInventoryWithdrawal = false;
	public $hasInventory = true;
	public $hasProjectedInventoryPurchases = false;
    protected $cashflowStatementService;

    public function boot(CashflowStatementService $cashflowStatementService) 
    {
        $this->cashflowStatementService = $cashflowStatementService;
    }

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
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
            $this->projectedSales = 0;
        } else {
            $this->projectedSales = $value;
        }
    }

    public function updatedProjectedExpenses($value)
    {
        if (!is_numeric($value)) {
            $this->projectedExpenses = 0;
        } else {
            $this->projectedExpenses = $value;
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

    public function validationMessage()
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Cannot Proceed',
            'text' => 'The value of projected sales must be greater than 0.',
            'showConfirmButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Okay',
        ]);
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
            $this->hasAdvanceCashInProjections,
            $this->hasExpenses,
            $this->hasPurchaseOrders,
            $this->hasBadOrders,
            $this->hasSalesReturns,
            $this->hasInventoryWithdrawals,
            $this->hasPayableTransactions,
            $this->hasReleasedLoans,
            $this->hasForReleaseLoans,
            $this->hasAdvanceCashOutProjections,
			$this->hasInventory,
			$this->hasProjectedInventoryPurchases,
            $this->hasProjectedSalesDepletedInventory,
            $this->daysForProjectedSales,
            $this->hasProjectedInventoryWithdrawalCreditMemo,
            $this->hasProjectedInventoryWithdrawal
        );

        return view('livewire.accounting.cash-flow.index', 
            compact('dates'));
    }
}
