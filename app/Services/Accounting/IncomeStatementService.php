<?php

namespace App\Services\Accounting;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use App\Enums\AccountTitleTypeEnum;
use App\Models\JournalEntry;

class IncomeStatementService
{
    public function generate($startDate, $endDate)
    {
        // Calculate the total revenue for the period
		$totalRevenue = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
				->join('accounting_transactions', 'accounting_transactions.id', '=', 'journal_entries.accounting_transaction_id')
				->where('chart_of_accounts.account_type', '=', AccountType::INCOME)
				->whereBetween('accounting_transactions.date', [$startDate, $endDate])
				->selectRaw('SUM(journal_entries.credit) as totalRevenue')
				->value('totalRevenue');

        // Calculate the total expenses for the period
		$totalExpenses = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
				->join('accounting_transactions', 'accounting_transactions.id', '=', 'journal_entries.accounting_transaction_id')
				->where('chart_of_accounts.account_type', '=', AccountType::EXPENSES)
				->whereBetween('accounting_transactions.date', [$startDate, $endDate])
				->selectRaw('SUM(journal_entries.debit) as totalExpenses')
				->value('totalExpenses');

        // Calculate the net income for the period
        $netIncome = $totalRevenue - $totalExpenses;

        // Return the income statement as an array
        return [
            'revenues' => (float) $totalRevenue,
            'expenses' => (float) $totalExpenses,
            'net_income' => (float)$netIncome,
        ];
    }
}
