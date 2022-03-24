<?php

namespace App\Console\Commands;

use App\Enums\WalletTransactionType;
use App\Models\WalletTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdatedWalletTransactionRemainingAmount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet-transaction:update-remaining-amount';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Wallet Transaction Remaining Amount.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $walletTransactions = WalletTransaction::where('type', WalletTransactionType::FUND)
            ->where('remaining_amount', null)
            ->get();

        $walletTransactionsCount = $walletTransactions->count();
        // dd($walletTransactionsCount);

        if ($walletTransactionsCount <= 0) {
            $this->info("Congrats, you don't have any work left to do here.");
            return;
        }

        if ($this->confirm('Updating remaining amount for ' . $walletTransactionsCount . ' wallet wallet transactions.' . PHP_EOL . 'Do you wish to continue?')) {
            $this->info('Updating remaining amount for wallet transactions...');
            try {
                DB::beginTransaction();
                $this->withProgressBar($walletTransactions, function($walletTransaction) {
                    $walletTransaction->remaining_amount = $walletTransaction->amount;
                    $walletTransaction->save();
                });
                DB::commit();
                $this->newLine();
                $this->info('The remaining amount has been updated for ' . $walletTransactionsCount . ' wallet transactions.');
            } catch(\Throwable $th) {
                DB::rollback();
                throw $th;
            }
        }
    }
}
