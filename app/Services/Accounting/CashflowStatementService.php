<?php

namespace App\Services\Accounting;

use App\Enums\AccountType;
use App\Enums\AccountTitleTypeEnum;
use App\Models\JournalEntry;
use App\Models\ChartOfAccount;
use App\Models\AccountingTransaction;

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
}
