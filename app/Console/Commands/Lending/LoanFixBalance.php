<?php

namespace App\Console\Commands\Lending;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LoanFixBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:fix-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix the balance of loans based on the remaining amount from paid principal amount.';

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
        $this->info('Fetching loans...');
        $loans = Loan::get();
        try {
            $progressBar = $this->output->createProgressBar($loans->count());
            foreach ($loans as $loan) {
                $paidPrincipalAmount = CollectionTransaction::selectRaw(
                    'COALESCE(SUM(collection_transactions.amount), 0) AS paid_principal'
                )
                    ->where('source_type', Payment::class)
                    ->where('type', CollectionTransactionType::PAYMENT)
                    ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                    ->where('loan_id', $loan->id)
					->whereNull('deleted_at')
                    ->pluck('paid_principal')
                    ->first();

                $loan->balance = max($loan->amount - $paidPrincipalAmount,0);
                $loan->state = $loan->balance <= 0 ? LoanState::FULLY_PAID : $loan->state;
                $loan->save();
                $progressBar->advance();
            }
            $progressBar->finish();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }

        $this->newLine();
        $this->info('The loan balances has been fixed.');
    }
}
