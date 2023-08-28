<?php

namespace App\Console\Commands;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\LoanPenalty;
use App\Traits\CollectionTrait;
use App\Enums\ChargeType;

// Todo: to remove
class AutomateLoanPenalty extends Command
{
    use Paymentable;
	use CollectionTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan-penalty:automate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automate generation of loan penalty when amortization is past due date and loan settings auto-penalty is on.';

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
        // $this->info('Searching for overdue amortizations...');
        // $collectionTransactions = CollectionTransaction::with(['loan', 'loan.loanSetting', 'loan.amortizationSchedules'])
		// 	->whereHas('loan', function ($query) {
		// 		$query->whereHas('loanSetting', function ($subQuery) {
		// 			$subQuery->where('is_automated_penalty', 1);
		// 		})
		// 		->has('amortizationSchedules');  // Ensures there's a related record in the amortization_schedules table
		// 	})
		// 	->where('source_type', 'App\\Models\\AmortizationSchedule')
		// 	->where('type', 'add')
		// 	->where('balance', '>', 0)
		// 	->where('principal_balance', '>', 0)
		// 	->whereNull('reference_id')
		// 	->whereNull('extra_parameter')
		// 	->whereDate('due_date_at', '<', now())
		// 	->orderByDesc('id')
		// 	->limit(150)
		// 	->get();
	
		// DB::beginTransaction();
		// try {
		// 	$progressBar = $this->output->createProgressBar($collectionTransactions->count());
		// 	foreach($collectionTransactions as $collectionTransaction) {
		// 			$customer = $collectionTransaction->borrower->customer;
		// 			$penalty = $collectionTransaction->amount * ($collectionTransaction->loan->loanSetting->penalty_percentage / 100);
		
		// 			$loanPenalty = new LoanPenalty([
		// 											'amortization_schedule_id' => $collectionTransaction->amortization_schedule_id,
		// 											'loan_id' => $collectionTransaction->loan_id,
		// 											'charge_type' => ChargeType::PENALTY,
		// 											'description' => 'Automated Loan Penalty for date of ' . (string)$collectionTransaction->due_date_at->format('Y-m-d'),
		// 											'amount' => $penalty,
		// 											'is_submitted' => true,
		// 											'is_automated' => true
		// 										]);
		// 			$loanPenalty->save();
		
		// 			$this->loanAddcollectionTransaction(
		// 										$loanPenalty,
		// 										$customer,
		// 										CollectionTransactionType::ADD(),
		// 										$penalty,
		// 										$collectionTransaction->due_date_at->format('Y-m-d'),
		// 										'Automated Loan Penalty for date of ' . $collectionTransaction->due_date_at->format('Y-m-d'),
		// 										$collectionTransaction
		// 									);
		// 		$progressBar->advance();
		// 	}
		// 	$progressBar->finish();
		// 	DB::commit();
		// } catch (\Exception $e) {
		// 	DB::rollBack();
		// 	dd($e);
		// } catch (\Throwable $th) {
		// 	DB::rollBack();
		// 	dd($th);
		// }
    }
}
