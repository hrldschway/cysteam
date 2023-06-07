<?php

namespace App\Services\Accounting;

use App\Models\JournalEntry;

class JournalEntryService
{
    public function create($chartOfAccountId, $transaction_date, $user_id, $source, $partner, $description, $debit = 0.00, $credit = 0.00): JournalEntry
    {
        $entry = new JournalEntry([
            'chart_of_account_id' => $chartOfAccountId,
            'transaction_date' => $transaction_date,
			'user_id' => $user_id,
			'source_id' => $source->id,
			'source_type' => get_class($source),
			'partner_id' => $partner->id,
			'partner_type' => get_class($partner),
			'description' => $description,
            'debit' => $debit,
            'credit' => $credit
        ]);
        $entry->save();

        return $entry;
    }
}
