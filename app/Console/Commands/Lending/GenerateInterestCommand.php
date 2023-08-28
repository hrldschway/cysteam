<?php

namespace App\Console\Commands\Lending;


use App\Models\CollectionTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Traits\CollectionTrait;
use Carbon\Carbon;
use App\Traits\Lending\LoanHelperTrait;
use App\Enums\CollectionTransactionType;
use App\Models\LoanPenalty;
use App\Enums\ChargeType;
use App\Models\AmortizationSchedule;
use Illuminate\Support\Facades\Log;

class GenerateInterestCommand extends Command
{
	use CollectionTrait;
	use LoanHelperTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:generate-interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate interest when amortization principal amount still not paid';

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
        $this->info('Processing collection transactions...');

		$today = Carbon::today();
        $collectionTransactions = CollectionTransaction::with('amortizationSchedule')
						->where('collection_transactions.source_type', 'App\Models\AmortizationSchedule')
						->where('collection_transactions.type', 'add')
						->where('collection_transactions.balance', '>', 0)
						->where('collection_transactions.principal_balance', '>', 0)
						->whereDate('collection_transactions.due_date_at', '<', $today)
						->whereNull('collection_transactions.reference_id')
						->whereNull('collection_transactions.extra_parameter')
						->orderBy('collection_transactions.due_date_at', 'asc')
						->limit(100)
						->get();

		$earliestCollectionTransactions = $collectionTransactions->groupBy('loan_id')->map(function ($transactions) {
			return $transactions->first();
		});
		
		DB::beginTransaction();
        try {
            $progressBar = $this->output->createProgressBar($collectionTransactions->count());
            foreach ($earliestCollectionTransactions as $collectionTransaction) {
				$dueDate = $collectionTransaction->due_date_at;
				$newDueDateAt = $this->getNewDueDate($collectionTransaction, $dueDate);
				$originalDueDate = $collectionTransaction->original_due_date_at;

				if ((string)$originalDueDate != (string)$dueDate) {
					$this->loanAddcollectionTransaction($collectionTransaction->amortizationSchedule, 
										$collectionTransaction->amortizationSchedule->loan->borrower->customer, 
										CollectionTransactionType::ADD(), 
										(float) $collectionTransaction->interest,
										$newDueDateAt,
										'Generated interest from missed amortization schedule',
										$collectionTransaction
									);
				}

				$collectionTransaction->due_date_at = $newDueDateAt; // para hindi ma pick up ulit ng cronjob until mag due sya
				$collectionTransaction->save();

				$this->adjustLoanCollectionTransactionDueDate($collectionTransaction, $dueDate);

				//Todo: move this to a trait or service
				if ($collectionTransaction->loan->loanSetting->is_automated_penalty) {
					$customer = $collectionTransaction->borrower->customer;
					$penaltyAmount = $collectionTransaction->amount * ($collectionTransaction->loan->loanSetting->penalty_percentage / 100);
		
					$loanPenalty = new LoanPenalty([
													'amortization_schedule_id' => $collectionTransaction->amortization_schedule_id,
													'loan_id' => $collectionTransaction->loan_id,
													'charge_type' => ChargeType::PENALTY,
													'description' => 'Automated Loan Penalty for date of ' . (string)$collectionTransaction->due_date_at->format('Y-m-d'),
													'amount' => $penaltyAmount,
													'is_submitted' => true,
													'is_automated' => true
												]);
					$loanPenalty->save();
		
					$this->loanAddcollectionTransaction(
														$loanPenalty,
														$customer,
														CollectionTransactionType::ADD(),
														$penaltyAmount,
														$collectionTransaction->due_date_at->format('Y-m-d'),
														'Automated Loan Penalty for date of ' . $collectionTransaction->due_date_at->format('Y-m-d'),
														$collectionTransaction
													);
				}

				$progressBar->advance();
			}

            $progressBar->finish();
			DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
			dd($e);
            DB::rollBack();
        }

        $this->newLine();
        $this->info('Collection transactions completed.');
    }
}
