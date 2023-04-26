<?php

namespace App\Services\Accounting;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;

class TrialBalanceService
{
    public function getTrialBalance()
    {
        $accounts = ChartOfAccount::all();
        $balances = [];

        foreach ($accounts as $account) {
            $balance = 0;

            $debits = JournalEntry::where('chart_of_account_id', $account->id)->sum('debit');
            $credits = JournalEntry::where('chart_of_account_id', $account->id)->sum('credit');

            $balance = $debits - $credits;

            $balances[$account->name] =(float) $balance;
        }

        return $balances;
    }
}
