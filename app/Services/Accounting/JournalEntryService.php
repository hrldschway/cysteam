<?php

namespace App\Services\Accounting;

use App\Models\JournalEntry;

class JournalEntryService
{
    public function create($chartOfAccountId, $accountingTransactionId, $debit = 0.00, $credit = 0.00): JournalEntry
    {
        $entry = new JournalEntry([
            'chart_of_account_id' => $chartOfAccountId,
            'accounting_transaction_id' => $accountingTransactionId,
            'debit' => $debit,
            'credit' => $credit
        ]);
        $entry->save();

        return $entry;
    }
}
