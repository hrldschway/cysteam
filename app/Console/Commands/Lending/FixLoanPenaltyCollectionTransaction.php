<?php

namespace App\Console\Commands\Lending;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Models\Borrower;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\LoanPenalty;
use App\Models\Payment;
use App\Models\User;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixLoanPenaltyCollectionTransaction extends Command
{
    use Paymentable;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lending:fix-loan-penalty-transaction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Adjust the balance of loan penalty transaction based on the amount and its payment.';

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
        $this->info('Searching for imported loan penalties...');
        $importedLoanPenalties = CollectionTransaction::select('collection_transactions.*')
            ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_penalty')
            ->leftJoin('collection_transactions as payments', function ($leftJoin) {
                $leftJoin->on('payments.reference_id', 'collection_transactions.id')
                    ->where('payments.source_type', Payment::class)
                    ->where('payments.type', CollectionTransactionType::PAYMENT);
            })
            ->where('collection_transactions.source_type', LoanPenalty::class)
            ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
            ->where('collection_transactions.remarks', ('Lending Loan ' . PaymentAmountType::PENALTY))
            ->groupBy(
                'collection_transactions.id',
                'collection_transactions.collection_id',
                'collection_transactions.collection_group_id',
                'collection_transactions.borrower_id',
                'collection_transactions.loan_id',
                'collection_transactions.amortization_schedule_id',
                'collection_transactions.source_id',
                'collection_transactions.source_type',
                'collection_transactions.due_date_at',
                'collection_transactions.type',
                'collection_transactions.amount',
                'collection_transactions.remarks',
                'collection_transactions.reference_id',
                'collection_transactions.balance',
                'collection_transactions.extra_parameter',
                'collection_transactions.transaction_code',
                'collection_transactions.payment_type',
                'collection_transactions.created_at',
                'collection_transactions.updated_at',
                'collection_transactions.deleted_at'
            )
            ->havingRaw('(collection_transactions.amount - paid_penalty) > 0')
            ->get();
        try {
            $progressBar = $this->output->createProgressBar($importedLoanPenalties->count());
            foreach ($importedLoanPenalties as $importedLoanPenalty) {
                $importedLoanPenalty->type = CollectionTransactionType::ADD;
                $importedLoanPenalty->save();
                if ($customer = Customer::where(
                    'id',
                    Borrower::select('customer_id')
                        ->where('id', $importedLoanPenalty->borrower_id)
                        ->pluck('customer_id')->first()
                )->first()) {
                    $loanPenaltyBalance = (float) $importedLoanPenalty->amount - $importedLoanPenalty->paid_penalty;
                    $payment = new Payment([
                        'collection_transaction_id' => $importedLoanPenalty->id,
                        'customer_id' => Borrower::select('customer_id')
                            ->where('id', $importedLoanPenalty->borrower_id)
                            ->pluck('customer_id')->first(),
                        'user_id' => User::select('id')->pluck('id')->first(),
                        'date' => $importedLoanPenalty->due_date_at,
                        'amount' => $loanPenaltyBalance,
                        'amount_to_words' => convertNumberToWords((float) $loanPenaltyBalance),
                        'payment_type' => PaymentType::CASH,
                        'payment_amount_type' => PaymentAmountType::PENALTY
                    ]);
                    $payment->save();
                    $transactionCode = $importedLoanPenalty->source_id . rand(1, 999999) . time() . User::select('id')->pluck('id')->first();
                    $this->collectionTransaction(
                        $payment,
                        $customer,
                        CollectionTransactionType::PAYMENT(),
                        $payment->amount,
                        null,
                        PaymentAmountType::PENALTY,
                        $transactionCode,
                        NULL
                    );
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
        $this->newLine();
        $this->info('---------------------------------------------');
        $this->newLine();
        $this->info('Searching for loan penalties...');
        $loanPenalties = CollectionTransaction::select('collection_transactions.*')
            ->selectRaw('COALESCE(SUM(payments.amount), 0) AS paid_penalty')
            ->leftJoin('collection_transactions as payments', function ($leftJoin) {
                $leftJoin->on('payments.reference_id', 'collection_transactions.id')
                    ->where('payments.source_type', Payment::class)
                    ->where('payments.type', CollectionTransactionType::PAYMENT);
            })
            ->where('collection_transactions.source_type', LoanPenalty::class)
            ->where('collection_transactions.type', CollectionTransactionType::ADD)
            ->groupBy(
                'collection_transactions.id',
                'collection_transactions.collection_id',
                'collection_transactions.collection_group_id',
                'collection_transactions.borrower_id',
                'collection_transactions.loan_id',
                'collection_transactions.amortization_schedule_id',
                'collection_transactions.source_id',
                'collection_transactions.source_type',
                'collection_transactions.due_date_at',
                'collection_transactions.type',
                'collection_transactions.amount',
                'collection_transactions.remarks',
                'collection_transactions.reference_id',
                'collection_transactions.balance',
                'collection_transactions.extra_parameter',
                'collection_transactions.transaction_code',
                'collection_transactions.payment_type',
                'collection_transactions.created_at',
                'collection_transactions.updated_at',
                'collection_transactions.deleted_at'
            )
            ->get();
        try {
            $progressBar = $this->output->createProgressBar($loanPenalties->count());
            foreach ($loanPenalties as $loanPenalty) {
                $loanPenalty->balance = $loanPenalty->amount - $loanPenalty->paid_penalty;
                $loanPenalty->save();
                $progressBar->advance();
            }
            $progressBar->finish();
        } catch (\Throwable $th) {
            DB::rollBack();
        } catch (\Exception $e) {
            DB::rollBack();
        }
        $this->newLine();
        $this->info('The loan penalty balances has been fixed.');
    }
}
