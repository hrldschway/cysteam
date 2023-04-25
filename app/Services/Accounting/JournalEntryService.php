<?php

namespace App\Services\Accounting;

use App\Models\JournalEntry;

class JournalEntryService
{
    public function create($chart_of_account_id, $accounting_transaction_id, $debit = 0.00, $credit = 0.00): JournalEntry
    {
        $entry = new JournalEntry([
            'chart_of_account_id' => $chart_of_account_id,
            'accounting_transaction_id' => $accounting_transaction_id,
            'debit' => $debit,
            'credit' => $credit
        ]);
        $entry->save();

        return $entry;
    }
}
