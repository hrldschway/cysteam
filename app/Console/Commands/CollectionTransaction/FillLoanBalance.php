<?php

namespace App\Console\Commands\CollectionTransaction;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FillLoanBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'collection-transaction:fill-loan-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill the loan balance of every payment.';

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
        $loans = Loan::select('id')->get();
        try {
            $progressBar = $this->output->createProgressBar($loans->count());
            foreach ($loans as $loan) {
                foreach ($paymentTypes = [
                    PaymentAmountType::LENDING_LOAN_PRINCIPAL,
                    PaymentAmountType::LENDING_LOAN_INTEREST,
                    PaymentAmountType::LENDING_LOAN_VAT,
                    PaymentAmountType::PENALTY
                ] as $paymentType) {
                    foreach ($collectionTransactionPayments = CollectionTransaction::where('loan_id', $loan->id)
                        ->where('payment_type', $paymentType)
                        ->where('source_type', Payment::class)
                        ->where('type', CollectionTransactionType::PAYMENT)
                        ->orderBy('due_date_at')
                        ->get() as $collectionTransactionPayment) {

                        $loanAmount = 0;
                        switch ($paymentType) {
                            case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
                                $loanAmount = (float) Loan::select('amount')
                                    ->where('id', $collectionTransactionPayment->loan_id)
                                    ->pluck('amount')
                                    ->first();
                                break;
                            case PaymentAmountType::LENDING_LOAN_INTEREST:
                                $loanAmount = (float) AmortizationSchedule::selectRaw(
                                    'SUM(amortization_schedules.interest) AS interest'
                                )
                                    ->where('amortization_schedules.loan_id', $loan->id)
                                    ->pluck('interest')
                                    ->first();
                                break;
                            case PaymentAmountType::LENDING_LOAN_VAT:
                                $loanAmount = AmortizationSchedule::selectRaw(
                                    'SUM(amortization_schedules.vat) AS vat'
                                )
                                    ->where('amortization_schedules.loan_id', $loan->id)
                                    ->pluck('vat')
                                    ->first();
                                break;
                        }

                        $paidAmount = CollectionTransaction::selectRaw('COALESCE(SUM(amount), 0) AS paid_amount')
                            ->where('loan_id', $loan->id)
                            ->where('payment_type', $paymentType)
                            ->where('source_type', Payment::class)
                            ->where('type', CollectionTransactionType::PAYMENT)
                            ->where('due_date_at', '<=', $collectionTransactionPayment->due_date_at)
                            ->pluck('paid_amount')
                            ->first();

                        $collectionTransactionPayment->loan_balance = ($loanAmount - $paidAmount);
                        $collectionTransactionPayment->save();
                    }
                }
                $progressBar->advance();
            }
            $progressBar->finish();
        } catch (\Throwable $th) {
            dump($th);
            DB::rollBack();
        } catch (\Exception $e) {
            dump($e);
            DB::rollBack();
        }
        $this->newLine();
        $this->info('Imported loan penalty balances has been fixed.');
    }
}
