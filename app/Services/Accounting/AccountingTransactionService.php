<?php

namespace App\Services\Accounting;

use App\Models\AccountingTransaction;

class AccountingTransactionService
{
    public function create($source_id, $source_type, $date = null): AccountingTransaction
    {
        $transaction = new AccountingTransaction([
            'source_id' => $source_id,
            'source_type' => $source_type,
			'date' => $date ?? date('Y-m-d H:i:s'),
			'is_processed' => false,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);
        $transaction->save();

        return $transaction;
    }

	public function review(AccountingTransaction $transaction, int $userId): AccountingTransaction
    {
        $transaction->reviewed_by = $userId;
        $transaction->reviewed_at = now();
        $transaction->save();

        return $transaction;
    }

	public function getUnprocessed(): AccountingTransaction
	{
		return AccountingTransaction::where('is_processed', false)->get();
	}

    public function process(AccountingTransaction $transaction)
    {
        if ($transaction->is_processed) {
            return false;
        }

        // Process the transaction
        // ...

        $transaction->is_processed = true;
        $transaction->save();

        return true;
    }
}
