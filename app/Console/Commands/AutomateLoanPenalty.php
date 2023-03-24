<?php

namespace App\Console\Commands;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutomateLoanPenalty extends Command
{
    use Paymentable;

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
        $this->info('Searching for overdue amortizations...');
        $overdueAmortizationSchedules = CollectionTransaction::withoutGlobalScopes()
            ->from('collection_transactions as amortizations')
            ->select(
                'amortizations.id',
                'amortizations.collection_id',
                'amortizations.loan_id',
                'amortizations.source_id as amortization_id',
                'amortizations.due_date_at',
                'amortizations.amount',
            )
            ->selectRaw('SUM(collected.amount) AS payment')
            ->selectRaw('(amortizations.amount - SUM(collected.amount)) AS balance')
            ->selectRaw('TRUNCATE((amortizations.amount * (loan_settings.penalty_percentage / 100)), 2) AS penalty')
            ->selectRaw("CONCAT_WS(' ', amortization_schedules.month, amortization_schedules.year) AS amortization_date")
            ->join('amortization_schedules', 'amortization_schedules.id', 'amortizations.source_id')
            ->leftJoin('collection_transactions as collected', function ($leftJoin) {
                $leftJoin->on('collected.reference_id', 'amortizations.id')
                    ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                        $leftJoin->on('cancelled.source_id', 'collected.source_id')
                            ->where('cancelled.type', CollectionTransactionType::CANCEL);
                    })
                    ->where('collected.source_type', Payment::class)
                    ->whereNull('cancelled.id');
            })
            ->leftJoin('loan_settings', 'loan_settings.loan_id', 'amortizations.loan_id')
            ->leftJoin('loan_penalties', function ($leftJoin) {
                $leftJoin->on('loan_penalties.amortization_schedule_id', 'amortizations.source_id')
                    ->where('is_automated', true);
            })
            ->where('amortizations.due_date_at', '<', Carbon::today()->format('Y-m-d'))
            ->where('loan_settings.is_automated_penalty', true)
            ->whereNull('loan_penalties.id')
            ->groupBy(
                'amortizations.id',
                'amortizations.collection_id',
                'amortizations.loan_id',
                'amortizations.source_id',
                'amortizations.amount',
                'amortizations.due_date_at',
                'loan_settings.is_automated_penalty',
                'loan_settings.penalty_percentage',
                'amortization_schedules.month',
                'amortization_schedules.year'
            )
            ->having('balance', '>', 0)
            ->get();

        if ($overdueAmortizationSchedules->isNotEmpty()) {
            DB::beginTransaction();
            try {
                $this->withProgressBar(
                    $overdueAmortizationSchedules,
                    function (CollectionTransaction $collectionTransaction) {
                        $this->automateLoanPenalty($collectionTransaction);
                    }
                );
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
            } catch (\Throwable $th) {
                DB::rollBack();
            }
        } else {
            $this->info('No overdue amortizations found.');
        }
    }
}
