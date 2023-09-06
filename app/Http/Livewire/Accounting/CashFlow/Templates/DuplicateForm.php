<?php

namespace App\Http\Livewire\Accounting\CashFlow\Templates;

use App\Models\AdvanceCashflowProjection;
use App\Models\CashflowTemplate;
use App\Models\ProjectedInventoryWithdrawal;
use App\Models\PurchaseInventoryProjection;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DuplicateForm extends ModalComponent
{
    use LivewireAlert;

    public $cashflowTemplate;
    public $description;

    protected function rules()
    {
        return [
            'description' => ['bail', 'nullable', function ($attr, $val, $fail) {
                if (preg_match('/^\S*$/u', $val) === false) {
                    $fail('No empty space allowed.');
                }
            }]
        ];
    }

    public function mount($cashflowTemplateId)
    {
        $this->cashflowTemplate = CashflowTemplate::find($cashflowTemplateId);
    }

    public function save()
    {
        $this->validate();

        $cashflowTemplatesCount = CashflowTemplate::count();

        $newCashflowTemplate = new CashflowTemplate(); 
        $newCashflowTemplate->description = trim($this->description) ?
            $this->description : 'Cashflow' . ' ' . ($cashflowTemplatesCount + 1);
        $newCashflowTemplate->start_date = !is_null($this->cashflowTemplate->start_date) ?
            Carbon::parse($this->cashflowTemplate->start_date)->format('Y-m-d') : null;
        $newCashflowTemplate->end_date = !is_null($this->cashflowTemplate->end_date) ?
            Carbon::parse($this->cashflowTemplate->end_date)->format('Y-m-d') : null;
        $newCashflowTemplate->beginning_balance = $this->cashflowTemplate->beginning_balance;
        $newCashflowTemplate->projected_sales = $this->cashflowTemplate->projected_sales;
        $newCashflowTemplate->projected_expenses = $this->cashflowTemplate->projected_expenses;
        $newCashflowTemplate->has_carts = $this->cashflowTemplate->has_carts;
        $newCashflowTemplate->has_account_receivables = $this->cashflowTemplate->has_account_receivables;
        $newCashflowTemplate->has_collection_transactions = $this->cashflowTemplate->has_collection_transactions;
        $newCashflowTemplate->has_advance_cash_in_projections = $this->cashflowTemplate->has_advance_cash_in_projections;
        $newCashflowTemplate->has_expenses = $this->cashflowTemplate->has_expenses;
        $newCashflowTemplate->has_purchase_orders = $this->cashflowTemplate->has_purchase_orders;
        $newCashflowTemplate->has_bad_orders = $this->cashflowTemplate->has_bad_orders;
        $newCashflowTemplate->has_sales_returns = $this->cashflowTemplate->has_sales_returns;
        $newCashflowTemplate->has_inventory_withdrawals = $this->cashflowTemplate->has_inventory_withdrawals;
        $newCashflowTemplate->has_payable_transactions = $this->cashflowTemplate->has_payable_transactions;
        $newCashflowTemplate->has_released_loans = $this->cashflowTemplate->has_released_loans;
        $newCashflowTemplate->has_for_release_loans = $this->cashflowTemplate->has_for_release_loans;
        $newCashflowTemplate->has_advance_cash_out_projections = $this->cashflowTemplate->has_advance_cash_out_projections;
        $newCashflowTemplate->has_inventory = $this->cashflowTemplate->has_inventory;
        $newCashflowTemplate->has_projected_inventory_purchases = $this->cashflowTemplate->has_projected_inventory_purchases;
        $newCashflowTemplate->has_projected_sales_depleted_inventory = $this->cashflowTemplate->has_projected_sales_depleted_inventory;
        $newCashflowTemplate->days_for_projected_sales = $this->cashflowTemplate->days_for_projected_sales;
        $newCashflowTemplate->has_projected_inventory_withdrawal_credit_memo = $this->cashflowTemplate->has_projected_inventory_withdrawal_credit_memo;
        $newCashflowTemplate->has_projected_inventory_withdrawal = $this->cashflowTemplate->has_projected_inventory_withdrawal;
        $newCashflowTemplate->save();

        // Advance Cashflow Projections Duplication
        foreach ($this->cashflowTemplate->advanceCashflowProjections as $advanceCashflowProjection) {
            $newAdvanceCashflowProjection = new AdvanceCashflowProjection();
            $newAdvanceCashflowProjection->cashflow_template_id = $newCashflowTemplate->id;
            $newAdvanceCashflowProjection->date = Carbon::parse($advanceCashflowProjection->date)->format('Y-m-d');
            $newAdvanceCashflowProjection->inventory_withdrawal_date = !is_null($advanceCashflowProjection->inventory_withdrawal_date) ?
                Carbon::parse($advanceCashflowProjection->inventory_withdrawal_date)->format('Y-m-d') : null;
            $newAdvanceCashflowProjection->description = $advanceCashflowProjection->description;
            $newAdvanceCashflowProjection->amount = $advanceCashflowProjection->amount;
            $newAdvanceCashflowProjection->type = $advanceCashflowProjection->type;
            $newAdvanceCashflowProjection->save();
        }

        // Projected Inventory Purchases Duplication
        foreach ($this->cashflowTemplate->purchaseInventoryProjections as $purchaseInventoryProjection) {
            $newPurchaseInventoryProjection = new PurchaseInventoryProjection();
            $newPurchaseInventoryProjection->cashflow_template_id = $newCashflowTemplate->id;
            $newPurchaseInventoryProjection->date = Carbon::parse($purchaseInventoryProjection->date)->format('Y-m-d');
            $newPurchaseInventoryProjection->description = $purchaseInventoryProjection->description;
            $newPurchaseInventoryProjection->value = $purchaseInventoryProjection->value;
            $newPurchaseInventoryProjection->is_confirmed = $purchaseInventoryProjection->is_confirmed;
            $newPurchaseInventoryProjection->save();
        }

        // Projected Inventory Withdrawals Duplication
        foreach ($this->cashflowTemplate->projectedInventoryWithdrawals as $projectedInventoryWithdrawal) {
            $newProjectedInventoryWithdrawal = new ProjectedInventoryWithdrawal();
            $newProjectedInventoryWithdrawal->cashflow_template_id = $newCashflowTemplate->id;
            $newProjectedInventoryWithdrawal->date = Carbon::parse($projectedInventoryWithdrawal->date)->format('Y-m-d');
            $newProjectedInventoryWithdrawal->claimed_date = !is_null($projectedInventoryWithdrawal->claimed_date) ?
                Carbon::parse($projectedInventoryWithdrawal->claimed_date)->format('Y-m-d') : null;
            $newProjectedInventoryWithdrawal->description = $projectedInventoryWithdrawal->description;
            $newProjectedInventoryWithdrawal->value = $projectedInventoryWithdrawal->value;
            $newProjectedInventoryWithdrawal->is_confirmed = $projectedInventoryWithdrawal->is_confirmed;
            $newProjectedInventoryWithdrawal->is_claimed = $projectedInventoryWithdrawal->is_claimed;
            $newProjectedInventoryWithdrawal->save();
        }

        $this->closeModal();
        $this->emitTo('accounting.cash-flow.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cashflow template was successfully duplicated.',
        ]);
    }

    public function render()
    {
        return view('livewire.accounting.cash-flow.templates.duplicate-form');
    }
}
