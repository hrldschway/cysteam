<?php

namespace App\Console\Commands\Lending;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Loan;
use App\Models\Payment;
use App\Traits\Lending\AmortizationSchedulable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeLoanAmortizationSchedules extends Command
{
    use AmortizationSchedulable;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lending:purge-loan-amortization';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Purge loan amortization schedules if loan's principal amount is fully paid.";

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
        $this->info('Searching the list of amortization schedules to purge...');
        $loans = Loan::select('loans.*')
            ->selectRaw('COALESCE(SUM(ct.amount), 0) AS paid_principal')
            ->leftJoin('collection_transactions as ct', function ($leftJoin) {
                $leftJoin->on('ct.loan_id', 'loans.id')
                    ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                        $leftJoin->on('cancelled.source_id', 'ct.source_id')
                            ->where('cancelled.source_type', Payment::class)
                            ->where('ct.type', CollectionTransactionType::CANCEL);
                    })
                    ->where('ct.source_type', Payment::class)
                    ->where('ct.type', CollectionTransactionType::PAYMENT)
                    ->where('ct.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                    ->whereNull('cancelled.id')
                    ->whereNull('ct.deleted_at');
            })
            ->groupBy(
                'loans.id',
                'loans.borrower_id',
                'loans.loan_number',
                'loans.amount',
                'loans.total_interest',
                'loans.total_vat',
                'loans.total_amount',
                'loans.balance',
                'loans.terms_type',
                'loans.terms',
                'loans.repayment_frequency',
                'loans.number_of_repayments',
                'loans.confirmed_amortization',
                'loans.net_proceeds',
                'loans.disclosure_received_by',
                'loans.state',
                'loans.created_at',
                'loans.updated_at',
                'loans.deleted_at'
            )
            ->havingRaw('(loans.amount - paid_principal) <= 0')
            ->get();

        try {
            $progressBar = $this->output->createProgressBar($loans->count());
            foreach ($loans as $loan) {
                foreach ($amortization = AmortizationSchedule::select('amortization_schedules.*')
                    ->join('collection_transactions as transaction', function ($join) {
                        $join->on('transaction.source_id', 'amortization_schedules.id')
                            ->where('transaction.source_type', AmortizationSchedule::class)
                            ->whereNull('transaction.deleted_at');
                    })
                    ->where('amortization_schedules.loan_id', $loan->id)
                    ->where('transaction.balance', '>', 0)
                    ->get() as $amortization) {
                    $this->purgeAmortizationSchedule($amortization);
                }
                $loan->state = LoanState::FULLY_PAID;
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
        $this->info('The amortization schedules has been purged.');
    }
}
