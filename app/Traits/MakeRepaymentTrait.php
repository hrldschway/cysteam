<?php

namespace App\Traits;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\Payment;
use App\Services\Lending\LoanFundService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait MakeRepaymentTrait
{
    /**
     * Process a loan payment
     * 
     * @param Payment $payment The payment model with already set fields
     * @param CollectionTransaction $parentCollectionTransaction The parent transaction (amortization)
     * @param Loan $loan The loan being paid
     * @param Customer $customer The customer making the payment
     * @param string $paymentType The type of payment (principal, interest, VAT)
     * @param string|null $transactionCode Optional transaction code
     * @return CollectionTransaction The created collection transaction
     */
    public function processLoanPayment(
        Payment $payment,
        CollectionTransaction $parentCollectionTransaction,
        Loan $loan,
        Customer $customer,
        string $paymentType,
        ?string $transactionCode = null
    ) {
        $collectionTransaction = null;

        DB::transaction(function () use (
            $payment,
            $parentCollectionTransaction,
            $loan,
            $customer, 
            $paymentType, 
            $transactionCode,
            &$collectionTransaction
        ) {
            // Get or create collection for this customer
            $collection = $this->getOrCreateCollection($customer);
            $amount = $payment->amount;

            // Create new collection transaction for the payment
            $collectionTransaction = new CollectionTransaction();
            $collectionTransaction->collection_id = $collection->id;
            $collectionTransaction->source_id = $payment->id;
            $collectionTransaction->source_type = get_class($payment);
            $collectionTransaction->amount = max($amount, 0);
            $collectionTransaction->balance = 0;
            $collectionTransaction->type = CollectionTransactionType::PAYMENT;
            $collectionTransaction->transaction_code = $transactionCode;
            $collectionTransaction->payment_type = $paymentType;
            $collectionTransaction->due_date_at = $payment->date;
            $collectionTransaction->reference_id = $payment->collection_transaction_id;
            $collectionTransaction->remarks = $payment->remarks ?? $paymentType;
            $collectionTransaction->collection_group_id = $parentCollectionTransaction->collection_group_id;
            $collectionTransaction->amortization_schedule_id = $parentCollectionTransaction->amortization_schedule_id;
            $collectionTransaction->loan_id = $loan->id;
            $collectionTransaction->borrower_id = $loan->borrower_id;
            $collectionTransaction->save();

            // Update customer collection record
            $collection->last_payment = $amount;
            $collection->last_payment_at = now();
            $collection->save();

            // Update parent transaction balances based on payment type
            $this->updateParentTransactionBalances($parentCollectionTransaction, $paymentType, $amount);

            // Update loan balance and check if fully paid
            $this->updateLoanBalances($loan, $parentCollectionTransaction->collection_id);
            
            // For principal payments, record in loan fund transactions
            if (($paymentType === PaymentAmountType::LENDING_LOAN_PRINCIPAL || 
				$paymentType === PaymentAmountType::LENDING_LOAN_INTEREST ||
				$paymentType === PaymentAmountType::LENDING_LOAN_VAT) && $amount > 0) {
                try {
                    // Get LoanFundService from the service container
                    $loanFundService = app(LoanFundService::class);
                    
                    // Record the repayment in loan fund transactions
                    $loanFundService->collectRepayment(
                        $loan,
                        $collectionTransaction,
                        $amount,
                        "$paymentType repayment for Loan #{$loan->loan_number}"
                    );
                } catch (\Exception $e) {
                    // Log error but don't fail the transaction
                    Log::error("Failed to record loan fund transaction: {$e->getMessage()}", [
                        'loan_id' => $loan->id,
                        'amount' => $amount,
                        'exception' => $e
                    ]);
                }
            }
        });

        return $collectionTransaction;
    }

    /**
     * Get or create a collection for a customer
     * 
     * @param Customer $customer The customer
     * @return Collection The collection for the customer
     */
    protected function getOrCreateCollection(Customer $customer): Collection
    {
        $collection = Collection::where('customer_id', $customer->id)->first();

        if (!$collection) {
            $collection = new Collection;
            $collection->customer_id = $customer->id;
            $collection->balance = 0;
            $collection->save();
        }

        return $collection;
    }

    /**
     * Update parent transaction balances based on payment type
     * 
     * @param CollectionTransaction $parentCollectionTransaction Parent transaction
     * @param string $paymentType Type of payment
     * @param float $amount Amount paid
     */
    protected function updateParentTransactionBalances(
        CollectionTransaction $parentCollectionTransaction, 
        string $paymentType, 
        float $amount
    ) {
        // Calculate total payments for each component
        $totalPrincipalAmountPaid = $this->getTotalPaymentsByType(
            $parentCollectionTransaction->loan_id,
            $parentCollectionTransaction->id,
            PaymentAmountType::LENDING_LOAN_PRINCIPAL
        );
        
        $totalInterestAmountPaid = $this->getTotalPaymentsByType(
            $parentCollectionTransaction->loan_id,
            $parentCollectionTransaction->id,
            PaymentAmountType::LENDING_LOAN_INTEREST
        );
        
        $totalVatAmountPaid = $this->getTotalPaymentsByType(
            $parentCollectionTransaction->loan_id,
            $parentCollectionTransaction->id,
            PaymentAmountType::LENDING_LOAN_VAT
        );

        // Update balances for each component
        if ($parentCollectionTransaction->amortizationSchedule) {
            $parentCollectionTransaction->principal_balance = max(
                $parentCollectionTransaction->amortizationSchedule->latest_principal - $totalPrincipalAmountPaid, 
                0
            );
            $parentCollectionTransaction->interest_balance = max(
                $parentCollectionTransaction->amortizationSchedule->latest_interest - $totalInterestAmountPaid, 
                0
            );
            $parentCollectionTransaction->vat_balance = max(
                $parentCollectionTransaction->amortizationSchedule->latest_vat - $totalVatAmountPaid, 
                0
            );
        }

        // Update overall transaction balance based on payment type
        switch ($paymentType) {
            case PaymentAmountType::LENDING_LOAN_PRINCIPAL:
                if ($amount > $parentCollectionTransaction->balance && $amount > 0) {
                    $parentCollectionTransaction->balance = 0;
                } else {
                    $parentCollectionTransaction->balance = max($parentCollectionTransaction->balance - $amount, 0);
                    $parentCollectionTransaction->principal_balance = max($parentCollectionTransaction->principal_balance - $amount, 0);
                 }
                break;
            case PaymentAmountType::LENDING_LOAN_INTEREST:
                $parentCollectionTransaction->balance = max($parentCollectionTransaction->balance - $amount, 0);
                $parentCollectionTransaction->interest_balance = max($parentCollectionTransaction->interest_balance - $amount, 0);
                break;
            case PaymentAmountType::LENDING_LOAN_VAT:
                $parentCollectionTransaction->balance = max($parentCollectionTransaction->balance - $amount, 0);
                $parentCollectionTransaction->vat_balance = max($parentCollectionTransaction->vat_balance - $amount, 0);
                break;
        }

        // IMPORTANT: Ensure balance matches sum of components
        if ($parentCollectionTransaction->source_type === 'App\Models\AmortizationSchedule') {
            $componentSum = 
                (float)$parentCollectionTransaction->principal_balance + 
                (float)$parentCollectionTransaction->interest_balance + 
                (float)$parentCollectionTransaction->vat_balance;
            
            $parentCollectionTransaction->balance = $componentSum;
        }

        $parentCollectionTransaction->save();
    }

    /**
     * Get total payments by payment type
     * 
     * @param int $loanId Loan ID
     * @param int $referenceId Reference transaction ID
     * @param string $paymentType Payment type
     * @return float Total payments
     */
    protected function getTotalPaymentsByType(int $loanId, int $referenceId, string $paymentType): float
    {
        return CollectionTransaction::where('loan_id', $loanId)
            ->where('reference_id', $referenceId)
            ->where('source_type', 'App\Models\Payment')
            ->where('type', 'payment')
            ->where('payment_type', $paymentType)
            ->sum('amount');
    }

    /**
     * Update loan balances after a payment
     * 
     * @param Loan $loan The loan
     * @param int $collectionId Collection ID
     */
    protected function updateLoanBalances(Loan $loan, int $collectionId)
    {
        // Calculate total PRINCIPAL payments only (this is the key change)
        $totalPrincipalAmountPaid = CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', 'App\Models\Payment')
            ->where('type', 'payment')
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
            ->sum('amount');
        
        // IMPORTANT: Update loan balance based ONLY on principal payments
        $loan->balance = max($loan->amount - $totalPrincipalAmountPaid, 0);
        
        // For display purposes, calculate total payments (principal, interest, VAT)
        $totalInterestAmountPaid = CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', 'App\Models\Payment')
            ->where('type', 'payment')
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
            ->sum('amount');
            
        $totalVatAmountPaid = CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', 'App\Models\Payment')
            ->where('type', 'payment')
            ->where('payment_type', PaymentAmountType::LENDING_LOAN_VAT)
            ->sum('amount');
        
        // Check if loan is fully paid - loan is fully paid when the principal is paid off
        // (we use <= 1 to account for small rounding errors)
        if ($loan->balance <= 1) {
            $loan->state = LoanState::FULLY_PAID;
            $this->completeAmortizationSchedules($loan);
        }
        
        // ALWAYS save the loan to update the balance
        $loan->save();
        
        // Log the balance update
        \Illuminate\Support\Facades\Log::info("Updated loan #{$loan->loan_number} principal balance to ₱{$loan->balance}");
    }

    /**
     * Recalculate future amortization schedules for diminishing balance loans
     * 
     * @param Loan $loan The loan
     * @param CollectionTransaction $currentTransaction Current transaction
     * @param float $amount Amount paid
     * @param string $paymentType Payment type
     */
    protected function recalculateFutureAmortizationSchedules(
        Loan $loan,
        CollectionTransaction $currentTransaction,
        float $amount,
        string $paymentType
    ) {
        // Only need to recalculate if principal payment exceeds current principal balance
        if ($paymentType == PaymentAmountType::LENDING_LOAN_PRINCIPAL && $amount > $currentTransaction->principal_balance) {
            // Get all upcoming amortization schedules
            $upcomingAmortizationSchedules = CollectionTransaction::where('loan_id', $loan->id)
                ->where('balance', '>', 0)
                ->where('type', 'add')
                ->where('source_type', 'App\Models\AmortizationSchedule')
                ->where('source_id', '<>', $currentTransaction->source_id)
                ->orderBy('id', 'asc')->get();
                
            $totalUpcomingAmortizationSchedules = count($upcomingAmortizationSchedules);
            
            if ($totalUpcomingAmortizationSchedules > 0) {
                // Calculate total principal payment to get remaining principal balance
                $totalPrincipalPayment = (float)CollectionTransaction::where('loan_id', $loan->id)
                    ->where('payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                    ->sum('amount');
                    
                $loanPrincipalBalance = $loan->amount - $totalPrincipalPayment;
                
                // Calculate new monthly principal amount
                $newMonthlyPrincipal = $loanPrincipalBalance / $totalUpcomingAmortizationSchedules;
                
                // Recalculate each upcoming schedule
                $runningPrincipalBalance = $loanPrincipalBalance;
                foreach ($upcomingAmortizationSchedules as $upcomingAmortizationSchedule) {
                    $newInterest = $runningPrincipalBalance * ($loan->interest_rate / 100);
                    $newVat = $newInterest * env('TAX');
                    
                    $totalPayment = $newMonthlyPrincipal + $newInterest + $newVat;
                    $runningPrincipalBalance -= $newMonthlyPrincipal;
                    
                    // Update the collection transaction
                    $upcomingAmortizationSchedule->amount = $totalPayment;
                    $upcomingAmortizationSchedule->principal_balance = $newMonthlyPrincipal;
                    $upcomingAmortizationSchedule->interest_balance = $newInterest;
                    $upcomingAmortizationSchedule->vat_balance = $newVat;
                    $upcomingAmortizationSchedule->balance = $totalPayment;
                    $upcomingAmortizationSchedule->save();
                    
                    // Update the amortization schedule
                    $amortizationSchedule = $upcomingAmortizationSchedule->amortizationSchedule;
                    $amortizationSchedule->latest_principal = $newMonthlyPrincipal;
                    $amortizationSchedule->latest_interest = $newInterest;
                    $amortizationSchedule->latest_vat = $newVat;
                    $amortizationSchedule->save();
                }
            }
        }
    }

    /**
     * Complete all amortization schedules when a loan is fully paid
     * 
     * @param Loan $loan The fully paid loan
     */
    protected function completeAmortizationSchedules(Loan $loan)
    {
        // Process partially paid collection transactions
        $partiallyPaidCollectionTransactions = CollectionTransaction::select('collection_transactions.*')
            ->selectRaw('SUM(payment.amount) as paid')
            ->where('collection_transactions.loan_id', $loan->id)
            ->leftJoin('collection_transactions as payment', function ($leftJoin) {
                $leftJoin->on('payment.reference_id', 'collection_transactions.id')
                    ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                        $leftJoin->on('cancelled.source_id', 'payment.source_id')
                            ->where('cancelled.source_type', Payment::class)
                            ->where('payment.type', CollectionTransactionType::CANCEL);
                    })
                    ->where('payment.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
                    ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                    ->where('payment.source_type', Payment::class)
                    ->whereNull('cancelled.id');
            })
            ->where('collection_transactions.source_type', AmortizationSchedule::class)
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
                'collection_transactions.deleted_at',
            )
            ->havingRaw('collection_transactions.amount > balance AND collection_transactions.balance != 0')
            ->get();

        // Mark partially paid transactions as having zero balance
        foreach ($partiallyPaidCollectionTransactions as $partiallyPaidCollectionTransaction) {
            $partiallyPaidCollectionTransaction->balance = 0;
            $partiallyPaidCollectionTransaction->save();
        }

        // Cancel unpaid transactions
        $unpaidCollectionTransactions = CollectionTransaction::where('loan_id', $loan->id)
            ->where('source_type', AmortizationSchedule::class)
            ->whereRaw('amount = balance')
            ->get();

        foreach ($unpaidCollectionTransactions as $unpaidCollectionTransaction) {
            $unpaidCollectionTransaction->type = CollectionTransactionType::CANCEL;
            $unpaidCollectionTransaction->save();
        }

        // For better UX, add a message when the loan is fully paid
        session()->flash('info', "Loan #{$loan->loan_number} has been fully paid! 🎉");
    }

    /**
     * Process penalty payments
     * 
     * @param Payment $payment Payment object with all required fields
     * @param CollectionTransaction $parentTransaction Parent transaction
     * @param Customer $customer Customer paying
     * @param string $paymentType Payment type 
     * @param string|null $transactionCode Transaction code
     * @return CollectionTransaction Created collection transaction
     */
    public function processPenaltyPayment(
        Payment $payment,
        CollectionTransaction $parentTransaction,
        Customer $customer,
        string $paymentType,
        ?string $transactionCode = null
    ) {
        $collectionTransaction = null;
        
        DB::transaction(function () use ($payment, $parentTransaction, $customer, $paymentType, $transactionCode, &$collectionTransaction) {
            $collection = $this->getOrCreateCollection($customer);
            $amount = $payment->amount;
            
            $collectionTransaction = new CollectionTransaction();
            $collectionTransaction->collection_id = $collection->id;
            $collectionTransaction->source_id = $payment->id;
            $collectionTransaction->source_type = get_class($payment);
            $collectionTransaction->amount = max($amount, 0);
            $collectionTransaction->balance = 0;
            $collectionTransaction->type = CollectionTransactionType::PAYMENT;
            $collectionTransaction->remarks = $payment->remarks ?? $paymentType;
            
            $collectionTransaction->loan_id = $parentTransaction->loan_id;
            $collectionTransaction->borrower_id = $parentTransaction->borrower_id;
            $collectionTransaction->amortization_schedule_id = $parentTransaction->amortization_schedule_id;
            $collectionTransaction->collection_group_id = $parentTransaction->collection_group_id;
            $collectionTransaction->reference_id = $parentTransaction->id;
            
            $collectionTransaction->transaction_code = $transactionCode;
            $collectionTransaction->payment_type = $payment->payment_amount_type ?? $paymentType;
            $collectionTransaction->due_date_at = $payment->date;
            $collectionTransaction->save();
            
            // Update parent transaction balance
            $totalAmountPayment = CollectionTransaction::where('reference_id', $parentTransaction->id)
                ->where('source_type', Payment::class)
                ->where('type', 'payment')
                ->whereNull('deleted_at')
                ->sum('amount');
                
            $parentTransaction->balance = max($parentTransaction->amount - $totalAmountPayment, 0);
            $parentTransaction->save();
            
            // Update collection
            $collection->last_payment = $amount;
            $collection->last_payment_at = now();
            $collection->save();
            
            // Record penalty payment in loan fund transactions
            if ($amount > 0) {
                try {
                    // Get loan for this transaction
                    $loan = Loan::find($parentTransaction->loan_id);
                    
                    if ($loan) {
                        // Get LoanFundService from the service container
                        $loanFundService = app(LoanFundService::class);
                        
                        // Record the penalty payment in loan fund transactions
                        $loanFundService->collectRepayment(
                            $loan,
                            $collectionTransaction,
                            $amount,
                            "Penalty payment for Loan #{$loan->loan_number}"
                        );
                    }
                } catch (\Exception $e) {
                    // Log error but don't fail the transaction
                    Log::error("Failed to record penalty loan fund transaction: {$e->getMessage()}", [
                        'loan_id' => $parentTransaction->loan_id,
                        'amount' => $amount,
                        'exception' => $e
                    ]);
                }
            }
        });
        
        return $collectionTransaction;
    }

    /**
     * Adjust loan collection transaction due dates
     * 
     * @param CollectionTransaction $collectionTransaction Transaction to start from
     * @param string $dueDate New due date
     */
    public function adjustLoanDueDates(CollectionTransaction $collectionTransaction, string $dueDate)
    {
        // Initialize a variable to keep track of the last updated due date
        $lastUpdatedDueDate = $dueDate;
        
        // Update the current transaction
        $collectionTransaction->due_date_at = $dueDate;
        $collectionTransaction->original_due_date_at = $dueDate;
        $collectionTransaction->save();

        // Get all upcoming due dates except the current transaction
        $upcomingCollectionTransactions = CollectionTransaction::with('amortizationSchedule')
            ->where('source_type', 'App\Models\AmortizationSchedule')
            ->where('type', 'add')
            ->where('balance', '>', 0)
            ->where('principal_balance', '>', 0)
            ->where('loan_id', $collectionTransaction->loan_id)
            ->where('id', '<>', $collectionTransaction->id)
            ->whereDate('due_date_at', '>', $dueDate)
            ->orderBy('due_date_at', 'asc')
            ->get();

        // Get loan for repayment frequency
        $loan = Loan::find($collectionTransaction->loan_id);
        if (!$loan) return;

        // Adjust all future due dates
        foreach ($upcomingCollectionTransactions as $upcomingCollectionTransaction) {
            // Calculate new due date based on repayment frequency
            $newDueDate = $this->calculateNextDueDate($lastUpdatedDueDate, $loan->repayment_frequency);
            
            $upcomingCollectionTransaction->due_date_at = $newDueDate;
            $upcomingCollectionTransaction->original_due_date_at = $newDueDate;
            $upcomingCollectionTransaction->save();
            
            $lastUpdatedDueDate = $newDueDate;
        }
    }
    
    /**
     * Calculate next due date based on repayment frequency
     * 
     * @param string $lastDueDate Previous due date
     * @param string $repaymentFrequency Repayment frequency
     * @return string Next due date
     */
    protected function calculateNextDueDate(string $lastDueDate, string $repaymentFrequency): string
    {
        $date = Carbon::parse($lastDueDate);
        
        switch ($repaymentFrequency) {
            case 'daily':
                return $date->addDay()->toDateString();
            case 'weekly':
                return $date->addWeek()->toDateString();
            case 'bimonthly':
                return $date->addDays(15)->toDateString();
            case 'monthly':
                return $date->addMonth()->toDateString();
            default:
                return $date->addMonth()->toDateString();
        }
    }
}
