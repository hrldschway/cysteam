<?php

namespace App\Services\Accounting;

use App\Enums\AccountType;
use App\Enums\AccountTitleTypeEnum;
use App\Enums\CashflowType;
use App\Models\JournalEntry;
use App\Models\ProjectedInventoryWithdrawal;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashflowStatementService
{
    public function generate($startDate, $endDate)
    {
        // Calculate the total cash inflows for the period
		$totalInflows = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
                ->join('accounting_transactions', 'accounting_transactions.id', '=', 'journal_entries.accounting_transaction_id')
                ->where('chart_of_accounts.account_type', '=', AccountType::ASSETS)
                ->where('chart_of_accounts.name', '=', AccountTitleTypeEnum::CASH)
                ->where('journal_entries.credit', '>', 0)
                ->whereBetween('accounting_transactions.date', [$startDate, $endDate])
                ->selectRaw('SUM(journal_entries.credit) as totalInflows')
                ->value('totalInflows');

		// Calculate the total cash outflows for the period
		$totalOutflows = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
				->join('accounting_transactions', 'accounting_transactions.id', '=', 'journal_entries.accounting_transaction_id')
				->where('chart_of_accounts.account_type', '=', AccountType::ASSETS)
				->where('chart_of_accounts.name', '=', AccountTitleTypeEnum::CASH)
				->where('journal_entries.debit', '>', 0)
				->whereBetween('accounting_transactions.date', [$startDate, $endDate])
				->selectRaw('SUM(journal_entries.debit) as totalOutflows')
				->value('totalOutflows');

        // Calculate the net cash flow for the period
        $netCashFlow = $totalInflows - $totalOutflows;

        // Return the cash flow statement as an array
        return [
            'cash_outflows' => (float) $totalOutflows,
            'cash_inflows' => (float) $totalInflows,
            'net_cash_flow' => (float) $netCashFlow,
        ];
    }

	public function getCashflowData(
        $selectedCashflowTemplate = 'Default',
        $startDateRange = null,
        $endDateRange = null,
        $beginningBalance = 0,
        $projectedSales = 0,
        $projectedExpenses = 0,
        $hasCarts = true,
        $hasAccountReceivables = true,
        $hasCollectionTransactions = true,
        $hasAdvanceCashInProjections = true,
        $hasExpenses = true,
        $hasPurchaseOrders = true,
        $hasBadOrders = true,
        $hasSalesReturns = true,
        $hasInventoryWithdrawals = true,
        $hasPayables = true,
        $hasDisbursements = true,
        $hasReleasedLoans = true,
        $hasForReleaseLoans = true,
        $hasAdvanceCashOutProjections = true,
		$hasInventory = true,
		$hasProjectedInventoryPurchases = true,
		$hasProjectedSalesDepletedInventory = true,
		$daysForProjectedSales = 1,
		$hasProjectedInventoryWithdrawalCreditMemo = true,
        $hasProjectedInventoryWithdrawal = true
    ) {
		$startDate = $startDateRange ? $startDateRange :  Carbon::parse(now()->startOfMonth())->format('Y-m-d');
        $endDate = $endDateRange ? $endDateRange : Carbon::parse(now()->addMonth()->endOfMonth())->format('Y-m-d');
        $dates = [];
        $carryOverIn = $beginningBalance; // Initialize with the beginning balance
        
		$initialInventory = !$hasInventory ? 0 : DB::table('inventories')->whereNull('deleted_at')->select(DB::raw('SUM(quantity * purchase_price) as total_value'))->first()->total_value ?? 0;
		$inventory = $initialInventory;

		// Fetch projected inventory purchases
		$projectedInventoryPurchases = !$hasProjectedInventoryPurchases ? [] : DB::table('purchase_inventory_projections')
			->whereBetween('date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('is_confirmed', 1)
            ->whereNull('deleted_at')
			->select('date', 'value')
			->get()
			->keyBy('date')
			->toArray();
	
        for ($date = new Carbon($startDate); $date->lte(new Carbon($endDate)); $date->addDay()) {
            $dates[$date->format('Y-m-d')] = [
                'in' => $carryOverIn, // Initialize with the carry-over "In" value
                'out' => $projectedExpenses,
				'inventory' => $inventory,
				'inventory_withdrawal' => 0,
        		'inventory_withdrawal_receivables' => 0,
                'balance' => 0,
            ];
            $carryOverIn = 0;
        }

		
		foreach ($dates as $date => $data) {
			$currentDate = new Carbon($date);
			$futureDate = $currentDate->copy()->addDays($daysForProjectedSales - 1)->format('Y-m-d');
			
			if (isset($dates[$futureDate])) {
				$dates[$futureDate]['in'] += $hasProjectedSalesDepletedInventory ? 0 : $projectedSales;
			}
		}
		

        // Fetch and sum data for each date from the 'expenses' table
        $expenses = !$hasExpenses ? [] : DB::table('expenses')
            ->whereBetween('expense_at', [$startDate, $endDate])
			->where('is_submitted', false)
            ->select(DB::raw('SUM(amount) as total_amount'), 'expense_at')
            ->groupBy('expense_at')
            ->get();

        // Fetch and sum data for each date from the 'purchase_orders' table
        $purchaseOrders = !$hasPurchaseOrders ? [] : DB::table('purchase_orders')
            ->whereBetween('due_date_at', [$startDate, $endDate])
			->where('state', 'In Progress')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(payable_amount) as total_amount'), 'due_date_at')
            ->groupBy('due_date_at')
            ->get();

		// Fetch and sum data for each date from the 'bad_orders' table
		$badOrders = !$hasBadOrders ? [] :  DB::table('bad_orders')
            ->whereBetween('date', [$startDate, $endDate])
			->where('is_returned', false)
			->where('is_submitted', false)
            ->select(DB::raw('SUM(amount) as total_amount'), 'date')
            ->groupBy('date')
            ->get();

		// Fetch and sum data for each date from the 'sales_returns' table
		$salesReturns = !$hasSalesReturns ? [] :  DB::table('sales_returns')
			->whereBetween('date_at', [$startDate, $endDate])
			->where('is_submitted', false)
			->select(DB::raw('SUM(amount) as total_amount'), 'date_at')
			->groupBy('date_at')
			->get();

		// Fetch and sum data for each date from the 'inventory_withdrawals' table
		$inventoryWithdrawals = !$hasInventoryWithdrawals ? [] :  DB::table('inventory_withdrawals')
			->whereBetween('date', [$startDate, $endDate])
            ->where('is_submitted', true)
            ->whereNull('deleted_at')
			->select(DB::raw('SUM(total_amount) as total_amount'), 'date')
			->groupBy('date')
			->get();

        // Fetch and sum data for each date from the 'payable_transactions' table
        $payables = !$hasPayables ? [] :  DB::table('payable_transactions')
            ->whereBetween('due_date_at', [$startDate, $endDate])
            ->where('type', 'add')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(balance) as total_amount'), 'due_date_at')
            ->groupBy('due_date_at')
            ->get();

        // Fetch and sum data for each date from the 'payable_transactions' table
        $disbursements = !$hasDisbursements ? [] :  DB::table('payable_transactions')
            ->whereBetween('due_date_at', [$startDate, $endDate])
            ->where('type', 'payment')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(amount) as total_amount'), 'due_date_at')
            ->groupBy('due_date_at')
            ->get();
        
        $releasedLoans = !$hasReleasedLoans ? [] :  DB::table('borrower_applications')
            ->whereBetween('released_date', [$startDate, $endDate])
            ->whereNotNull('released_date')
            ->whereNotNull('received_date')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(approved_amount) as total_amount'), 'released_date')
            ->groupBy('released_date')
            ->get();
        
        $forReleaseLoans = !$hasForReleaseLoans ? [] :  DB::table('borrower_applications')
            ->whereBetween('released_date', [$startDate, $endDate])
            ->whereNotNull('released_date')
            ->whereNull('received_date')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(approved_amount) as total_amount'), 'released_date')
            ->groupBy('released_date')
            ->get();
        
		$advanceCashOutProjections = !$hasAdvanceCashOutProjections ? [] :  DB::table('advance_cashflow_projections')
            ->whereBetween('date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('type', CashflowType::CASH_OUT)
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(amount) as total_amount'), 'date')
            ->groupBy('date')
            ->get();

        // Fetch and sum data for each date from the 'carts' table
        $carts = !$hasCarts ? [] :  DB::table('carts')
            ->whereBetween('receipt_date', [$startDate, $endDate])
			->where('payment_type', 'Cash')
            ->select(DB::raw('SUM(total_sales) as total_sales'), 'receipt_date')
            ->groupBy('receipt_date')
            ->get();

        // Fetch and sum data for each date from the 'collection_transactions' table
        $acountReceivables = !$hasAccountReceivables ? [] :  DB::table('collection_transactions')
            ->whereBetween('due_date_at', [$startDate, $endDate])
			->where('balance', '>', 0)
			->where('type', 'add')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(balance) as total_amount'), 'due_date_at')
            ->groupBy('due_date_at')
            ->get();

		$collectionTransactions = !$hasCollectionTransactions ? [] :  DB::table('collection_transactions')
            ->whereBetween('due_date_at', [$startDate, $endDate])
			->where('amount', '>', 0)
			->where('type', 'payment')
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(amount) as total_amount'), 'due_date_at')
            ->groupBy('due_date_at')
            ->get();
        
        $advanceCashInProjections = !$hasAdvanceCashInProjections ? [] :  DB::table('advance_cashflow_projections')
            ->whereBetween('date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('type', CashflowType::CASH_IN)
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(amount) as total_amount'), 'date')
            ->groupBy('date')
            ->get();

		$projectedInventoryWithdrawalCreditMemos = !$hasProjectedInventoryWithdrawalCreditMemo ? [] :  DB::table('projected_inventory_withdrawals')
            ->whereBetween('claimed_date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('is_confirmed', 1)
			->where('is_claimed', 1)
            ->whereNull('deleted_at')
            ->select(DB::raw('SUM(value) as total_amount'), 'claimed_date')
            ->groupBy('claimed_date')
            ->get();

		$advanceCashInProjectionsInventories = !$hasAdvanceCashInProjections ? [] :  DB::table('advance_cashflow_projections')
            ->whereBetween('inventory_withdrawal_date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('type', CashflowType::CASH_IN)
            ->whereNull('deleted_at')
			->whereNotNull('inventory_withdrawal_date')
            ->select(DB::raw('SUM(amount) as total_amount'), 'inventory_withdrawal_date')
            ->groupBy('inventory_withdrawal_date')
            ->get();

        // Update 'out' values based on fetched data
        foreach ($expenses as $expense) {
            $dates[$expense->expense_at]['out'] += $expense->total_amount;
        }
        foreach ($badOrders as $badOrder) {
            $dates[$badOrder->date]['out'] += $badOrder->total_amount;
        }
		foreach ($purchaseOrders as $order) {
            $dates[$order->due_date_at]['out'] += $order->total_amount;
        }
		foreach ($salesReturns as $salesReturn) {
            $dates[$salesReturn->date_at]['out'] += $salesReturn->total_amount;
        }
		foreach ($inventoryWithdrawals as $inventoryWithdrawal) {
            $dates[$inventoryWithdrawal->date]['out'] += $inventoryWithdrawal->total_amount;
        }
		foreach ($purchaseOrders as $order) {
            $dates[$order->due_date_at]['out'] += $order->total_amount;
        }
        foreach ($payables as $transaction) {
            $dates[$transaction->due_date_at]['out'] += $transaction->total_amount;
        }
        foreach ($disbursements as $transaction) {
            $dates[$transaction->due_date_at]['out'] += $transaction->total_amount;
        }
        foreach ($releasedLoans as $releasedLoan) {
            $dates[$releasedLoan->released_date]['out'] += $releasedLoan->total_amount;
        }
        foreach ($forReleaseLoans as $forReleaseLoan) {
            $dates[$forReleaseLoan->released_date]['out'] += $forReleaseLoan->total_amount;
        }
		foreach ($advanceCashOutProjections as $advanceCashOutProjection) {
            $dates[$advanceCashOutProjection->date]['out'] += $advanceCashOutProjection->total_amount;
        }

        // Update 'in' values based on fetched data
        foreach ($carts as $cart) {
            $dates[Carbon::parse($cart->receipt_date)->format('Y-m-d')]['in'] += $cart->total_sales;
        }
		foreach ($acountReceivables as $transaction) {
            $dates[$transaction->due_date_at]['in'] += $transaction->total_amount;
        }        
        foreach ($collectionTransactions as $transaction) {
            $dates[$transaction->due_date_at]['in'] += $transaction->total_amount;
        }

		foreach ($advanceCashInProjections as $advanceCashInProjection) {
            $dates[$advanceCashInProjection->date]['in'] += $advanceCashInProjection->total_amount;
        }
		
		foreach ($projectedInventoryWithdrawalCreditMemos as $projectedInventoryWithdrawalCreditMemo) {
            $dates[$projectedInventoryWithdrawalCreditMemo->claimed_date]['in'] += $projectedInventoryWithdrawalCreditMemo->total_amount;
        }

		$advanceCashInProjectionsInventoryWithdrawals = [];
		foreach ($advanceCashInProjectionsInventories as $advanceCashInProjectionsInventory) {
			$advanceCashInProjectionsInventoryWithdrawals[$advanceCashInProjectionsInventory->inventory_withdrawal_date] = [
				'total_amount' => $advanceCashInProjectionsInventory->total_amount,
				'inventory_withdrawal_date' => $advanceCashInProjectionsInventory->inventory_withdrawal_date
			];
        }

		$projectedInventoryWithdrawals = !$hasProjectedInventoryWithdrawal ? [] : DB::table('projected_inventory_withdrawals')
			->whereBetween('date', [$startDate, $endDate])
            ->when($selectedCashflowTemplate != 'Default', function ($query) use ($selectedCashflowTemplate) {
                $query->where('cashflow_template_id', $selectedCashflowTemplate);
            })
            ->where('is_confirmed', 1)
            ->whereNull('deleted_at')
			->select('date', 'value')
			->get()
			->keyBy('date')
			->toArray();
		
		$carryOverInventoryWithdrawalReceivables = 0;
        // Calculate balance for each date
        foreach ($dates as $date => &$data) {
			$formattedDate = Carbon::parse($date)->format('Y-m-d');

			// Add projected inventory purchases if available for this date
			if (isset($projectedInventoryPurchases[$formattedDate])) {
				$inventory += $projectedInventoryPurchases[$formattedDate]->value;
			}
			
			// Deduct projected inventory withdrawals
			if (isset($projectedInventoryWithdrawals[$formattedDate])) {
				$inventory -= $projectedInventoryWithdrawals[$formattedDate]->value;
				$carryOverInventoryWithdrawalReceivables += $projectedInventoryWithdrawals[$formattedDate]->value;
			}
			
			$data['inventory_withdrawal_receivables'] = $carryOverInventoryWithdrawalReceivables;

			if ($hasProjectedSalesDepletedInventory) {
				// Existing logic for advanceCashInProjectionsInventoryWithdrawals
				if (isset($advanceCashInProjectionsInventoryWithdrawals[$formattedDate])) {
					$inventory -= $advanceCashInProjectionsInventoryWithdrawals[$formattedDate]['total_amount'];
				}
		
				// Deplete inventory based on projected sales
				if ($inventory > 0) {
					$inventory -= $projectedSales;
					if ($inventory < 0) {
						$inventory = 0;
					}
		
					$currentDate = new Carbon($formattedDate);
					$futureDate = $currentDate->copy()->addDays($daysForProjectedSales - 1)->format('Y-m-d');
		
					if (isset($dates[$futureDate])) {
						$dates[$futureDate]['in'] += $projectedSales;
					}
				}
			}

			$data['inventory'] = $inventory; // Update the inventory value for this date
            $data['balance'] = $data['in'] - $data['out'];
			
            $carryOverIn = $data['balance']; // Update the carry-over "In" value for the next date
            if (isset($dates[Carbon::parse($date)->addDay()->format('Y-m-d')])) {
                $dates[Carbon::parse($date)->addDay()->format('Y-m-d')]['in'] += $carryOverIn;
            }
        }

        return $dates;
    }
}