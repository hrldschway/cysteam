<?php

namespace App\Http\Livewire\Accounting\CashFlow;

use App\Enums\CashflowType;
use App\Models\AdvanceCashflowProjection;
use App\Models\CashflowTemplate;
use App\Models\ProjectedInventoryWithdrawal;
use App\Models\PurchaseInventoryProjection;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use App\Services\Accounting\CashflowStatementService;
use Carbon\Carbon;

class Index extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'selectedCashflowTemplate' => ['except' => 'Default'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null],
        'beginningBalance' => ['except' => 0],
        'projectedSales' => ['except' => 0],
        'projectedExpenses' => ['except' => 0]
    ];


    public $selectedCashflowTemplate = 'Default';
    public $cashflowTemplate;
    public $description;
    public $startDateRange = null;
    public $endDateRange = null;
    public $beginningBalance = 0;
    public $projectedSales = 0;
    public $projectedExpenses = 0;
    public $hasCarts = true;
    public $hasAccountReceivables = true;
    public $hasCollectionTransactions = true;
    public $hasAdvanceCashInProjections = true;
    public $hasExpenses = true;
    public $hasPurchaseOrders = true;
    public $hasBadOrders = true;
    public $hasSalesReturns = true;
    public $hasInventoryWithdrawals = true;
    public $hasPayables = true;
    public $hasDisbursements = true;
    public $hasReleasedLoans = true;
    public $hasForReleaseLoans = true;
    public $hasAdvanceCashOutProjections = true;
    public $hasProjectedSalesDepletedInventory = false;
    public $daysForProjectedSales = 1;
    public $hasProjectedInventoryWithdrawalCreditMemo = true;
    public $hasProjectedInventoryWithdrawal = true;
	public $hasInventory = true;
	public $hasProjectedInventoryPurchases = true;
    protected $cashflowStatementService;

    protected function rules()
    {
        return ['cashflowTemplate.description' => ['bail', 'nullable']];
    }

    public function mount()
    {
        if ($this->selectedCashflowTemplate != 'Default') {
            $cashflowTemplate = CashflowTemplate::find($this->selectedCashflowTemplate);
            $this->startDateRange = !is_null($cashflowTemplate->start_date) ? 
                Carbon::parse($cashflowTemplate->start_date)->format('Y-m-d') : 
                    Carbon::parse(now()->startOfMonth())->format('Y-m-d');
            $this->endDateRange = !is_null($cashflowTemplate->end_date) ? 
                Carbon::parse($cashflowTemplate->end_date)->format('Y-m-d') : 
                    Carbon::parse(now()->addMonth()->endOfMonth())->format('Y-m-d');
        } else {
            $this->startDateRange = Carbon::parse(now()->startOfMonth())->format('Y-m-d');
            $this->endDateRange = Carbon::parse(now()->addMonth()->endOfMonth())->format('Y-m-d');
        }
    }

    public function boot(CashflowStatementService $cashflowStatementService) 
    {
        $this->cashflowStatementService = $cashflowStatementService;
    }

    public function save()
    {
        $cashflowTemplateCount = CashflowTemplate::count();

        if ($this->selectedCashflowTemplate != 'Default') {
            $this->cashflowTemplate = CashflowTemplate::find($this->selectedCashflowTemplate);
            $this->cashflowTemplate->description = $this->description != '' ? $this->description : $this->cashflowTemplate->description;
        } else {
            $this->cashflowTemplate = new CashflowTemplate();
            $this->cashflowTemplate->description = trim($this->description) ? 
                $this->description : 'Cashflow' . ' ' . ($cashflowTemplateCount + 1);
        }
        $this->cashflowTemplate->start_date = isset($this->startDateRange) ? 
            Carbon::parse($this->startDateRange)->format('Y-m-d') : null;
        $this->cashflowTemplate->end_date = isset($this->endDateRange) ? 
            Carbon::parse($this->endDateRange)->format('Y-m-d') : null;
        $this->cashflowTemplate->beginning_balance = $this->cashflowTemplate->beginning_balance == 0.00 ? 
            (float)$this->beginningBalance : $this->beginningBalance;
        $this->cashflowTemplate->projected_sales = $this->cashflowTemplate->projected_sales == 0.00 ? 
            (float)$this->projectedSales : $this->projectedSales;
        $this->cashflowTemplate->projected_expenses = $this->cashflowTemplate->projected_expenses == 0.00 ? 
            (float)$this->projectedExpenses : $this->projectedExpenses;
        $this->cashflowTemplate->has_carts = $this->hasCarts;
        $this->cashflowTemplate->has_account_receivables = $this->hasAccountReceivables;
        $this->cashflowTemplate->has_collection_transactions = $this->hasCollectionTransactions;
        $this->cashflowTemplate->has_advance_cash_in_projections = $this->hasAdvanceCashInProjections;
        $this->cashflowTemplate->has_expenses = $this->hasExpenses;
        $this->cashflowTemplate->has_purchase_orders = $this->hasPurchaseOrders;
        $this->cashflowTemplate->has_bad_orders = $this->hasBadOrders;
        $this->cashflowTemplate->has_sales_returns = $this->hasSalesReturns;
        $this->cashflowTemplate->has_inventory_withdrawals = $this->hasInventoryWithdrawals;
        $this->cashflowTemplate->has_payable_transactions = $this->hasPayables;
        $this->cashflowTemplate->has_disbursements = $this->hasDisbursements;
        $this->cashflowTemplate->has_released_loans = $this->hasReleasedLoans;
        $this->cashflowTemplate->has_for_release_loans = $this->hasForReleaseLoans;
        $this->cashflowTemplate->has_advance_cash_out_projections = $this->hasAdvanceCashOutProjections;
        $this->cashflowTemplate->has_inventory = $this->hasInventory;
        $this->cashflowTemplate->has_projected_inventory_purchases = $this->hasProjectedInventoryPurchases;
        $this->cashflowTemplate->has_projected_sales_depleted_inventory = $this->hasProjectedSalesDepletedInventory;
        $this->cashflowTemplate->days_for_projected_sales = $this->daysForProjectedSales;
        $this->cashflowTemplate->has_projected_inventory_withdrawal_credit_memo = $this->hasProjectedInventoryWithdrawalCreditMemo;
        $this->cashflowTemplate->has_projected_inventory_withdrawal = $this->hasProjectedInventoryWithdrawal;
        $this->cashflowTemplate->save();

        $advanceCashInCashflowProjections = AdvanceCashflowProjection::where('type', CashflowType::CASH_IN)
            ->whereNull('deleted_at')->whereNull('cashflow_template_id')->get();
        if ($advanceCashInCashflowProjections) {
            foreach ($advanceCashInCashflowProjections as $advanceCashInCashflowProjection) {
                $advanceCashInCashflowProjection->cashflow_template_id = $this->cashflowTemplate->id;
                $advanceCashInCashflowProjection->save();
            }
        }

        $advanceCashOutCashflowProjections = AdvanceCashflowProjection::where('type', CashflowType::CASH_OUT)
            ->whereNull('deleted_at')->whereNull('cashflow_template_id')->get();
        if ($advanceCashOutCashflowProjections) {
            foreach ($advanceCashOutCashflowProjections as $advanceCashOutCashflowProjection) {
                $advanceCashOutCashflowProjection->cashflow_template_id = $this->cashflowTemplate->id;
                $advanceCashOutCashflowProjection->save();
            }
        }

        $projectedInventoryPurchases = PurchaseInventoryProjection::whereNull('cashflow_template_id')->get();
        if ($projectedInventoryPurchases) {
            foreach ($projectedInventoryPurchases as $projectedInventoryPurchase) {
                $projectedInventoryPurchase->cashflow_template_id = $this->cashflowTemplate->id;
                $projectedInventoryPurchase->save();
            }
        }

        $projectedInventoryWithdrawals = ProjectedInventoryWithdrawal::whereNull('cashflow_template_id')->get();
        if ($projectedInventoryWithdrawals) {
            foreach ($projectedInventoryWithdrawals as $projectedInventoryWithdrawal) {
                $projectedInventoryWithdrawal->cashflow_template_id = $this->cashflowTemplate->id;
                $projectedInventoryWithdrawal->save();
            }
        }

        $this->updatedSelectedCashflowTemplate($this->cashflowTemplate->id);

        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cashflow template was successfully saved.',
        ]);
    }

    public function updatedSelectedCashflowTemplate($value)
    {
        $this->selectedCashflowTemplate = $value;
        if ($value != 'Default') {
            $this->cashflowTemplate = CashflowTemplate::find($this->selectedCashflowTemplate);
            $this->description = $this->cashflowTemplate->description;
            $this->startDateRange = $this->cashflowTemplate->start_date != null ? 
                $this->cashflowTemplate->start_date : Carbon::parse(now()->startOfMonth())->format('Y-m-d');
            $this->endDateRange = $this->cashflowTemplate->end_date != null ? 
                $this->cashflowTemplate->end_date : Carbon::parse(now()->addMonth()->endOfMonth())->format('Y-m-d');
            $this->beginningBalance = $this->cashflowTemplate->beginning_balance == 0.00 ? 
                (int)$this->cashflowTemplate->beginning_balance : $this->cashflowTemplate->beginning_balance;
            $this->projectedSales = $this->cashflowTemplate->projected_sales == 0.00 ? 
                (int)$this->cashflowTemplate->projected_sales : $this->cashflowTemplate->projected_sales;
            $this->projectedExpenses = $this->cashflowTemplate->projected_expenses == 0.00 ? 
                (int)$this->cashflowTemplate->projected_expenses : $this->cashflowTemplate->projected_expenses;
            $this->hasCarts = $this->cashflowTemplate->has_carts;
            $this->hasAccountReceivables = $this->cashflowTemplate->has_account_receivables;
            $this->hasCollectionTransactions = $this->cashflowTemplate->has_collection_transactions;
            $this->hasAdvanceCashInProjections = $this->cashflowTemplate->has_advance_cash_in_projections;
            $this->hasExpenses = $this->cashflowTemplate->has_expenses;
            $this->hasPurchaseOrders = $this->cashflowTemplate->has_purchase_orders;
            $this->hasBadOrders = $this->cashflowTemplate->has_bad_orders;
            $this->hasSalesReturns = $this->cashflowTemplate->has_sales_returns;
            $this->hasInventoryWithdrawals = $this->cashflowTemplate->has_inventory_withdrawals;
            $this->hasPayables = $this->cashflowTemplate->has_payable_transactions;
            $this->hasDisbursements = $this->cashflowTemplate->has_disbursements;
            $this->hasReleasedLoans = $this->cashflowTemplate->has_released_loans;
            $this->hasForReleaseLoans = $this->cashflowTemplate->has_for_release_loans;
            $this->hasAdvanceCashOutProjections = $this->cashflowTemplate->has_advance_cash_out_projections;
            $this->hasInventory = $this->cashflowTemplate->has_inventory;
            $this->hasProjectedInventoryPurchases = $this->cashflowTemplate->has_projected_inventory_purchases;
            $this->hasProjectedSalesDepletedInventory = $this->cashflowTemplate->has_projected_sales_depleted_inventory;
            $this->daysForProjectedSales = $this->cashflowTemplate->days_for_projected_sales;
            $this->hasProjectedInventoryWithdrawalCreditMemo = $this->cashflowTemplate->has_projected_inventory_withdrawal_credit_memo;
            $this->hasProjectedInventoryWithdrawal = $this->cashflowTemplate->has_projected_inventory_withdrawal;
            $this->emitTo('accounting.cash-flow.index', 'refresh');
        } else {
            $this->defaultVariablesValues();
        }
    }

    public function defaultVariablesValues()
    {
        $this->description = null;
        $this->startDateRange = null;
        $this->endDateRange = null;
        $this->beginningBalance = 0.00;
        $this->projectedSales = 0.00;
        $this->projectedExpenses = 0.00;
        $this->hasCarts = true;
        $this->hasAccountReceivables = true;
        $this->hasCollectionTransactions = true;
        $this->hasAdvanceCashInProjections = true;
        $this->hasExpenses = true;
        $this->hasPurchaseOrders = true;
        $this->hasBadOrders = true;
        $this->hasSalesReturns = true;
        $this->hasInventoryWithdrawals = true;
        $this->hasPayables = true;
        $this->hasDisbursements = true;
        $this->hasReleasedLoans = true;
        $this->hasForReleaseLoans = true;
        $this->hasAdvanceCashOutProjections = true;
        $this->hasInventory = true;
        $this->hasProjectedInventoryPurchases = true;
        $this->hasProjectedSalesDepletedInventory = false;
        $this->daysForProjectedSales = 1;
        $this->hasProjectedInventoryWithdrawalCreditMemo = true;
        $this->hasProjectedInventoryWithdrawal = true;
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
            $this->selectedCashflowTemplate,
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
            $this->hasPayables,
            $this->hasDisbursements,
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
