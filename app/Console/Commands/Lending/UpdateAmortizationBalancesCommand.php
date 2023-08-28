<?php

namespace App\Console\Commands\Lending;


use App\Models\CollectionTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Traits\CollectionTrait;
use App\Traits\Lending\LoanHelperTrait;
// use Illuminate\Support\Facades\Log;
use App\Enums\PaymentAmountType;

class UpdateAmortizationBalancesCommand extends Command
{
	use CollectionTrait;
	use LoanHelperTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:update-amortization-balances';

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

        $collectionTransactions = CollectionTransaction::where('collection_transactions.source_type', 'App\Models\AmortizationSchedule')
						->where('collection_transactions.type', 'add')
						->where('collection_transactions.balance', '>', 0)
						->where('collection_transactions.principal_balance', '<=', 0)
						->whereNull('collection_transactions.reference_id')
						->whereNull('collection_transactions.extra_parameter')
						->orderBy('collection_transactions.due_date_at', 'asc')
						->limit(3000)
						->get();

		DB::beginTransaction();
        try {
            $progressBar = $this->output->createProgressBar($collectionTransactions->count());
            foreach ($collectionTransactions as $collectionTransaction) {
				if ($collectionTransaction->amortizationSchedule) {
					$totalPrincipalAmountPaid = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)->where('reference_id', $collectionTransaction->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)->sum('amount');
					$totalInterestAmountPaid = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)->where('reference_id', $collectionTransaction->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)->sum('amount');
					$totalVatAmountPaid = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)->where('reference_id', $collectionTransaction->id)->where('source_type', 'App\Models\Payment')->where('type', 'payment')->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)->sum('amount');
					if (($collectionTransaction->amortizationSchedule->latest_principal - $totalPrincipalAmountPaid) < 0 || ($collectionTransaction->amortizationSchedule->latest_principal - $totalPrincipalAmountPaid) == 0) {
						$collectionTransaction->balance = 0;
					}else{
						$collectionTransaction->principal_balance = max((float)$collectionTransaction->amortizationSchedule->latest_principal - $totalPrincipalAmountPaid, 0);
						$collectionTransaction->interest_balance = max((float)$collectionTransaction->amortizationSchedule->latest_interest - $totalInterestAmountPaid, 0);
						$collectionTransaction->vat_balance = max((float)$collectionTransaction->amortizationSchedule->latest_vat- $totalVatAmountPaid, 0);
					}
					$collectionTransaction->save();
				}else{
					// Log::error('Amortization Schedule missing for Collection Transaction ID: ' . $collectionTransaction->id);
				}

				$progressBar->advance();
			}

            $progressBar->finish();
			DB::commit();
        } catch (\Throwable $th) {
			dd($th);
            DB::rollBack();
        } catch (\Exception $e) {
			dd($e);
            DB::rollBack();
        }

        $this->newLine();
        $this->info('Collection transactions completed.');
    }
}
