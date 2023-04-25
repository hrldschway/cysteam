<?php

namespace App\Console\Commands;

use App\Services\Accounting\AccountingTransactionService;
use Illuminate\Console\Command;

class ProcessAccountingTransactions extends Command
{
    protected $signature = 'accounting:process-accounting-transactions';
    protected $description = 'Process unprocessed accounting transactions';

    protected $transactionService;

    public function __construct(AccountingTransactionService $transactionService)
    {
        parent::__construct();
        $this->transactionService = $transactionService;
    }

    public function handle()
    {
        $transactions = $this->transactionService->getUnprocessed();

        foreach ($transactions as $transaction) {
            $this->transactionService->process($transaction);
        }

        $this->info('Processing complete!');
    }
}
