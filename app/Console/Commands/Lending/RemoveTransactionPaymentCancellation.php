<?php

namespace App\Console\Commands\Lending;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveTransactionPaymentCancellation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'collection-transaction:remove-payment-cancellation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove the collection transactions that are replicated when reverting a collection transaction payment.';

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
        $this->info('Searching for transaction payments...');
        $collectionTransactions = CollectionTransaction::select('collection_transactions.*')
            ->selectRaw('cancelled.id as cancelled_id')
            ->selectRaw('cancelled.created_at as cancelled_at')
            ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                    ->where('cancelled.source_type', Payment::class)
                    ->where('cancelled.type', CollectionTransactionType::CANCEL);
            })
            ->where('collection_transactions.source_type', Payment::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('cancelled.id', '!=', null)
            ->get();
        try {
            $progressBar = $this->output->createProgressBar($collectionTransactions->count());
            foreach ($collectionTransactions as $collectionTransaction) {
                $collectionTransaction->type = CollectionTransactionType::CANCEL;
                $collectionTransaction->updated_at = $collectionTransaction->cancelled_at;
                $collectionTransaction->save();
                CollectionTransaction::where('id', $collectionTransaction->cancelled_id)->forceDelete();
                $progressBar->advance();
            }
            $progressBar->finish();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }
        $this->newLine();
        $this->info('The collection transaction has been removed.');
    }
}
