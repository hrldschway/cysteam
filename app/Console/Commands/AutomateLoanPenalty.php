<?php

namespace App\Console\Commands;

use App\Enums\CollectionTransactionType;
use App\Models\CollectionTransaction;
use App\Traits\Receivable\Paymentable;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\LoanPenalty;
use App\Traits\CollectionTrait;
use App\Enums\ChargeType;
use App\Enums\PaymentAmountType;
use App\Models\Loan;
use App\Models\Payment;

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
        // Retrieve collection transactions due yesterday
        $yesterday = Carbon::yesterday()->toDateString();
        $transactions = CollectionTransaction::whereDate('due_date_at', $yesterday)
            ->where('balance', '>', 0)
            ->get();

        foreach ($transactions as $transaction) {
            $loan = $transaction->loan;

            // Check if the loan has auto-penalty enabled
            if ($loan && $loan->loanSetting && $loan->loanSetting->is_automated_penalty) {
                // Check if full payment for VAT or Interest is missing
                $totalVatPaid = Payment::where('collection_transaction_id', $transaction->id)
                    ->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_VAT)
                    ->sum('amount');
                $totalInterestPaid = Payment::where('collection_transaction_id', $transaction->id)
                    ->where('payment_amount_type', PaymentAmountType::LENDING_LOAN_INTEREST)
                    ->sum('amount');

                $amortizationSchedule = $transaction->amortizationSchedule;

                if ($totalVatPaid >= $amortizationSchedule->vat || $totalInterestPaid >= $amortizationSchedule->interest) {
                    // Cancel penalty generation if either VAT or Interest is fully paid
                    $this->info('No penalty generated for loan ID: ' . $loan->id);
                    continue;
                }

                // Calculate penalty as 2% of the loan amount
                $penaltyAmount = $loan->amount * ($loan->interest_rate / 100);
				$penaltyAmountWithVat = $penaltyAmount + ($penaltyAmount * $loan->vat_percentage);

                // Create a new loan penalty
                LoanPenalty::create([
                    'amortization_schedule_id' => $transaction->amortization_schedule_id,
                    'loan_id' => $loan->id,
                    'user_id' => null, // Assuming automated process, no user
                    'charge_type' => ChargeType::PENALTY,
                    'description' => 'Automated penalty for missed payment',
                    'amount' => $penaltyAmountWithVat,
                    'is_submitted' => false,
                    'is_automated' => true,
                ]);
            }
        }

        return 0;
    }
}
