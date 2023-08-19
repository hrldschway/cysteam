<?php

namespace App\Services\Accounting;

use App\Models\AccountingTransaction;
use App\Services\Accounting\JournalEntryService;
use App\Enums\AccountTitleTypeEnum;
use App\Models\ChartOfAccount;

class AccountingTransactionService
{
    public function create($source, $event = 'create', $date = null): AccountingTransaction
    {
        if ($event == 'create') {
            $transaction = new AccountingTransaction([
                'source_id' => $source->id,
                'source_type' => get_class($source),
                'date' => $date ?? date('Y-m-d H:i:s'),
                'is_processed' => false,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);
            $transaction->save();
    
            return $transaction;
        } elseif ($event == 'update') {
            // Todo: Temporary code just for possible error.
            $transaction = AccountingTransaction::updateOrCreate(['source_id' => $source->id,
                'source_type' => get_class($source),
                'date' => $date ?? date('Y-m-d H:i:s'),
                'is_processed' => false,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);

            return $transaction;
        }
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

        $this->processDebitCredit($transaction);

        $transaction->is_processed = true;
        $transaction->save();
		
        return true;
    }

	private function processDebitCredit($transaction){
		// Todo: create Journal Entry
		// $journalEntryService = new JournalEntryService;

		// switch($transaction->source_type) {
		// 	case "App\Models\Cart":
		// 		foreach($transaction->source->cartItems as $cartItem) {
		// 			dd($cartItem->item->income_coa_id);
		// 			// $cartItem->item->income_coa_id
		// 			// $cartItem->item->expense_coa_id
		// 			// $cartItem->item->inventory_coa_id
		// 		}
		// 		break;
		// }
	}
}
