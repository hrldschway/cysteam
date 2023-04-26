<?php

namespace App\Services;

use App\Models\AccountingGeneralLedger;
use Illuminate\Support\Facades\DB;

class AccountingGeneralLedgerService
{
	public function createRecord(array $data)
    {
        return AccountingGeneralLedger::create($data);
    }

    public function generateGeneralLedger()
    {
        $generalLedgers = DB::table('journal_entries')
            ->join('chart_of_accounts', 'journal_entries.chart_of_account_id', '=', 'chart_of_accounts.id')
            ->join('accounting_transactions', 'journal_entries.accounting_transaction_id', '=', 'accounting_transactions.id')
            ->select(
                'chart_of_accounts.id as chart_of_account_id',
                DB::raw('SUM(debit) as debit'),
                DB::raw('SUM(credit) as credit')
            )
            ->groupBy('chart_of_accounts.id')
            ->get();

        foreach ($generalLedgers as $generalLedger) {
            AccountingGeneralLedger::create([
                'chart_of_account_id' => $generalLedger->chart_of_account_id,
                'debit' => $generalLedger->debit,
                'credit' => $generalLedger->credit,
            ]);
        }
    }

	// sample to use createRecord
	// $data = [
	// 	'chart_of_account_id' => 1,
	// 	'accounting_transaction_id' => 1,
	// 	'journal_entry_id' => 1,
	// 	'debit' => 100,
	// 	'credit' => 0,
	// ];

	// $ledgerService = new AccountingGeneralLedgerService();
	// $ledgerService->createRecord($data);
}
