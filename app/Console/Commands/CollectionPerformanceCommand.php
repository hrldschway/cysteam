<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use App\Models\CollectionPerformance;
use App\Models\CollectionTransaction;
use Illuminate\Support\Carbon;

class CollectionPerformanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'collection:performance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate collection performance daily based on collection transaction data';

    /**
     * Execute the console command.
     *
     * @return mixed
     * @throws \Exception
     */
    public function handle()
    {
		$collectionTransactionsDue = CollectionTransaction::whereDate('due_date_at', date('Y-m-d'))
			->where('type', 'add')
			->get();
		
		$collectionTransactionsPastDue = CollectionTransaction::whereDate('due_date_at', '<' ,date('Y-m-d'))
			->where('type', 'add')
			->get();
		
		// Note: due_date_at is the date of payment
		$collectionTransactionsPayment = CollectionTransaction::whereDate('due_date_at', date('Y-m-d'))
			->where('type', 'payment')
			->get();

		$collectionTransactionsDueInSevenDays = CollectionTransaction::whereDate('due_date_at', '>' ,date('Y-m-d'))
			->whereDate('due_date_at', '<=', Carbon::now()->addDays(8))
			->where('type', 'add')
			->get();
		
		$collectionPerformance = new CollectionPerformance();
		$collectionPerformance->date=now();

		$collectionPerformance->past_due_ids=$collectionTransactionsPastDue->pluck('id');
		$collectionPerformance->due_ids=$collectionTransactionsDue->pluck('id');
		$collectionPerformance->payment_ids=$collectionTransactionsPayment->pluck('id');
		$collectionPerformance->due_in_seven_days_ids=$collectionTransactionsDueInSevenDays->pluck('id');

		$collectionPerformance->past_due=$collectionTransactionsPastDue->sum('balance');
		$collectionPerformance->due=$collectionTransactionsDue->sum('balance');
		$collectionPerformance->payment=$collectionTransactionsPayment->sum('amount');
		$collectionPerformance->due_in_seven_days=$collectionTransactionsDueInSevenDays->sum('amount');

		$collectionPerformance->save();

		/**
		 * Todo: Add email notification or slack hook
		 */
    }
}
