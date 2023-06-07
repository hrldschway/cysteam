<?php

namespace App\Services\Accounting;

use App\Models\AccountingTransaction;
use App\Services\Accounting\JournalEntryService;
use App\Enums\AccountTitleTypeEnum;
use App\Models\ChartOfAccount;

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
		// 		if ($transaction->source->payment_type === 'Cash') {
		// 			$chartOfAccountCash = ChartOfAccount::where('name', AccountTitleTypeEnum::CASH)->first();
		// 			if ($chartOfAccountCash) {
		// 				// $chartOfAccountId, $transaction_date, $user_id, $source, $partner, $description, $debit = 0.00, $credit = 0.00
		// 				$journalEntryService->create($chartOfAccountCash->id, $transaction->id, $transaction->source->total_sales, 0);
		// 			}
		// 		}elseif ($transaction->source->payment_type === 'Credit') {
		// 			$chartOfAccountReceivables = ChartOfAccount::where('name', AccountTitleTypeEnum::ACCOUNTS_RECEIVABLE)->first();
		// 			if ($chartOfAccountReceivables) {
		// 				$journalEntryService->create($chartOfAccountReceivables->id, $transaction->id, $transaction->source->total_sales, 0);
		// 			}
		// 		}
		// 		break;
		// }
	}
}
