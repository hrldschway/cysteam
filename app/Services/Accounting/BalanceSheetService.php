<?php

namespace App\Services\Accounting;

use App\Enums\AccountType;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;

class BalanceSheetService
{
    public function generate()
    {
        // Calculate the total balances of asset accounts
		$assetTotal = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
                ->where('chart_of_accounts.account_type', '=', AccountType::ASSETS)
                ->selectRaw('SUM(journal_entries.debit) - SUM(journal_entries.credit) as asset_total')
                ->value('asset_total');

        // Calculate the total balances of liability accounts
		$liabilityTotal = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
                ->where('chart_of_accounts.account_type', '=', AccountType::LIABILITIES)
                ->selectRaw('SUM(journal_entries.credit) - SUM(journal_entries.debit) as liability_total')
                ->value('liability_total');

        // Calculate the total balances of equity accounts
		$equityTotal = JournalEntry::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entries.chart_of_account_id')
                ->where('chart_of_accounts.account_type', '=', AccountType::EQUITY)
                ->selectRaw('SUM(journal_entries.credit) - SUM(journal_entries.debit) as equity_total')
                ->value('equity_total');

        // Calculate the total assets
        $totalAssets = $assetTotal;

        // Calculate the total liabilities and equity
        $totalLiabilitiesAndEquity = $liabilityTotal + $equityTotal;

        // Return the balance sheet as an array
        return [
            'assets' => (float) $totalAssets,
            'liabilities' => (float) $liabilityTotal,
            'equity' => (float) $equityTotal,
            'total' =>(float)  $totalLiabilitiesAndEquity,
        ];
    }
}
