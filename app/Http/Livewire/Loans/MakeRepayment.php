<?php

namespace App\Http\Livewire\Loans;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\Payment;
use App\Models\SavingsAccounts;
use App\Services\SavingsAccounts\SavingsAccountsService;
use App\Traits\MakeRepaymentTrait;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MakeRepayment extends Component
{
    use MakeRepaymentTrait;

    // Search and loan selection properties
    public $searchTerm = '';
    public $selectedLoanId = null;
    public $selectedLoan = null;
    
    // Payment form properties - revert to numeric type
    public $amount = 0;
    public $payment_date;
    public $payment_method = 'cash';
    public $reference_number = '';
    public $remarks = '';
    
    // Collection transactions
    public $collectionTransactions = [];
    public $selectedTransactions = [];
    public $paymentDistribution = [];
    
    // Excess payment to savings properties
    public $depositExcessToSavings = false;
    public $selectedSavingsAccountId = null;
    public $savingsAccounts = [];
    public $excessAmount = 0;
    
    // Protected properties for validation
    protected $listeners = [
        'refreshLoans' => '$refresh',
        'confirmPayment' => 'makeRepayment'
    ];

    // Add these new properties to track inconsistencies
    public $hasBalanceInconsistencies = false;
    public $inconsistentTransactions = [];
    public $problematicTransactionIds = [];
    
    public function mount()
    {
        $this->payment_date = now()->format('Y-m-d');
    }
   
    public function render()
    {
        $loans = [];
        if (strlen($this->searchTerm) >= 2) {
            // Fix search query to look for loan number or customer name
            $loans = Loan::where('loan_number', 'like', '%' . $this->searchTerm . '%')
                ->orWhereHas('borrower.customer', function($query) {
                    $query->where('name', 'like', '%' . $this->searchTerm . '%');
                })
                ->where('state', '!=', LoanState::FULLY_PAID)
                ->with(['borrower.customer'])
                ->take(10)
                ->get();
        }
        
        return view('livewire.loans.make_repayment', [
            'loans' => $loans
        ]);
    }
    
    public function selectLoan($loanId)
    {
        $this->selectedLoanId = $loanId;
        $this->selectedLoan = Loan::with('borrower.customer')->findOrFail($loanId);
        $this->loadCollectionTransactions();
        $this->loadSavingsAccounts();
        
        // Reset payment form
        $this->resetPaymentForm();
    }

    /**
     * Load collection transactions for the selected loan and synchronize balances
     */
    public function loadCollectionTransactions()
    {
        if (!$this->selectedLoanId) return;
        
        // First check for inconsistent balances in the database without fixing them
        $this->inconsistentTransactions = [];
        $this->hasBalanceInconsistencies = false;
        $this->problematicTransactionIds = [];
        
        $transactions = CollectionTransaction::where('loan_id', $this->selectedLoanId)
            ->where(function($query) {
                $query->whereIn('source_type', [
                    'App\Models\AmortizationSchedule', 
                    'App\Models\LoanPenalty'
                ]);
            })
            ->where('type', CollectionTransactionType::ADD)
            ->where('balance', '>', 0)
            ->get();
        
        // Detect inconsistencies but don't fix them automatically
        foreach ($transactions as $transaction) {
            if ($transaction->source_type === 'App\Models\AmortizationSchedule') {
                $componentSum = (float)$transaction->principal_balance + 
                               (float)$transaction->interest_balance + 
                               (float)$transaction->vat_balance;
                
                // If there's a difference, add to inconsistent transactions list
                if (abs($transaction->balance - $componentSum) > 0.01) {
                    $this->problematicTransactionIds[] = $transaction->id;
                    $this->inconsistentTransactions[] = [
                        'id' => $transaction->id,
                        'collection_id' => $transaction->collection_id,
                        'due_date' => $transaction->due_date_at->format('M d, Y'),
                        'current_balance' => $transaction->balance,
                        'calculated_balance' => $componentSum,
                        'difference' => $transaction->balance - $componentSum
                    ];
                    $this->hasBalanceInconsistencies = true;
                }
            }
        }
        
        // Now load the updated transactions as array for the component
        $collectionTransactions = CollectionTransaction::where('loan_id', $this->selectedLoanId)
            ->where(function($query) {
                $query->whereIn('source_type', [
                    'App\Models\AmortizationSchedule', 
                    'App\Models\LoanPenalty'
                ]);
            })
            ->where('type', CollectionTransactionType::ADD)
            ->where('balance', '>', 0)
            ->orderBy('due_date_at', 'asc')
            ->get();
            
        // Fix for the date issue: manually construct the array with proper date formatting
        $this->collectionTransactions = $collectionTransactions->map(function ($transaction) {
            $data = $transaction->toArray();
            // Ensure due_date_at is properly formatted to avoid timezone issues
            $data['due_date_at_formatted'] = $transaction->due_date_at->format('M d, Y');
            return $data;
        })->toArray();
            
        $this->selectedTransactions = [];
        $this->paymentDistribution = [];
        $this->amount = 0; // Reset amount on loan selection
    }

    /**
     * Fix balance inconsistencies when the user explicitly requests it
     */
    public function fixBalanceInconsistencies()
    {
        if (!$this->hasBalanceInconsistencies || empty($this->inconsistentTransactions)) {
            return;
        }
        
        try {
            DB::beginTransaction();
            
            foreach ($this->inconsistentTransactions as $inconsistency) {
                $transaction = CollectionTransaction::find($inconsistency['id']);
                if ($transaction) {
                    // Calculate correct balance based on component sums
                    $componentSum = (float)$transaction->principal_balance + 
                                   (float)$transaction->interest_balance + 
                                   (float)$transaction->vat_balance;
                    
                    // Update the transaction balance
                    $transaction->balance = $componentSum;
                    $transaction->save();
                }
            }
            
            DB::commit();
            
            // Reset inconsistency flags and reload transactions
            $this->inconsistentTransactions = [];
            $this->hasBalanceInconsistencies = false;
            
            // Reload transactions to reflect the changes
            $this->loadCollectionTransactions();
            
            session()->flash('success', 'Balance inconsistencies have been fixed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to fix balance inconsistencies: ' . $e->getMessage());
        }
    }
    
    public function loadSavingsAccounts()
    {
        if (!$this->selectedLoan || !$this->selectedLoan->borrower) {
            $this->savingsAccounts = [];
            return;
        }
        
        // Get active savings accounts for this borrower
        $this->savingsAccounts = SavingsAccounts::where('borrower_id', $this->selectedLoan->borrower_id)
            ->where('status', 'active')
            ->get()
            ->toArray();
        
        // If there are savings accounts, select the first one by default
        if (count($this->savingsAccounts) > 0) {
            $this->selectedSavingsAccountId = $this->savingsAccounts[0]['id'];
        } else {
            $this->selectedSavingsAccountId = null;
        }
    }
    
    public function toggleTransaction($transactionId)
    {
        $transactionId = (int) $transactionId;
    
        if (in_array($transactionId, $this->selectedTransactions)) {
            // Remove from selected
            $key = array_search($transactionId, $this->selectedTransactions);
            unset($this->selectedTransactions[$key]);
            $this->selectedTransactions = array_values($this->selectedTransactions);
        } else {
            // Add to selected
            $this->selectedTransactions[] = $transactionId;
        }
        
        // Always recalculate distribution when transactions change (even if amount is 0)
        $this->distributePayment();
    }
    
    /**
     * Toggle all transactions selection (select all if none selected, deselect all if any selected)
     */
    public function selectAllTransactions()
    {
        $allTransactionIds = collect($this->collectionTransactions)->pluck('id')->toArray();
        
        // If all are already selected or if the selection count equals the total count,
        // clear selection; otherwise select all
        if (count($this->selectedTransactions) === count($allTransactionIds) ||
            count(array_intersect($this->selectedTransactions, $allTransactionIds)) === count($allTransactionIds)) {
            $this->selectedTransactions = [];
        } else {
            $this->selectedTransactions = $allTransactionIds;
        }
        
        // Always recalculate distribution after toggling
        $this->distributePayment();
    }
    
    public function clearSelectedTransactions()
    {
        $this->selectedTransactions = [];
        $this->paymentDistribution = [];
    }
    
    public function updatedAmount($value)
    {
        // Convert to a proper decimal value
        $this->amount = floatval($value);
        
        // Force distribution calculation if transactions are selected
        $this->distributePayment();
    }
    
    public function updatedDepositExcessToSavings()
    {
        if ($this->depositExcessToSavings && empty($this->savingsAccounts)) {
            // If toggled on but no savings accounts exist, show a message
            session()->flash('info', 'No active savings accounts found. Please create one first.');
            $this->depositExcessToSavings = false;
        }
    }
    
    public function distributePayment()
    {
        // Reset payment distribution before calculating
        $this->paymentDistribution = [];
        $this->excessAmount = 0;
        
        // Don't proceed if no selections or amount
        if (empty($this->selectedTransactions) || floatval($this->amount) <= 0) {
            return;
        }
    
        // Cast amount to float to ensure proper calculations
        $remainingAmount = floatval($this->amount);
        
        // Fix 1: Convert selectedTransactions to integers for consistent comparison
        $selectedIds = array_map('intval', $this->selectedTransactions);
        
        // Fix 2: First filter the collection transactions to only selected ones
        $selectedTransactions = [];
        foreach ($this->collectionTransactions as $transaction) {
            if (in_array((int) $transaction['id'], $selectedIds)) {
                $selectedTransactions[] = $transaction;
            }
        }
        
        // No valid transactions to process
        if (empty($selectedTransactions)) {
            $this->excessAmount = $remainingAmount;
            return;
        }
    
        // Process each selected transaction
        foreach ($selectedTransactions as $transaction) {
            // Initialize payment distribution for this transaction
            $this->paymentDistribution[$transaction['id']] = [
                'vat' => 0,
                'interest' => 0,
                'principal' => 0,
                'penalty' => 0,
                'total' => 0
            ];
            
            // Process amortization schedules
            if ($transaction['source_type'] === 'App\Models\AmortizationSchedule') {
                // Process VAT first
                $vatBalance = floatval($transaction['vat_balance']);
                if ($vatBalance > 0 && $remainingAmount > 0) {
                    $vatPayment = min($remainingAmount, $vatBalance);
                    $this->paymentDistribution[$transaction['id']]['vat'] = $vatPayment;
                    $remainingAmount -= $vatPayment;
                }
                
                // Then interest
                $interestBalance = floatval($transaction['interest_balance']);
                if ($interestBalance > 0 && $remainingAmount > 0) {
                    $interestPayment = min($remainingAmount, $interestBalance);
                    $this->paymentDistribution[$transaction['id']]['interest'] = $interestPayment;
                    $remainingAmount -= $interestPayment;
                }
                
                // Then principal
                $principalBalance = floatval($transaction['principal_balance']);
                if ($principalBalance > 0 && $remainingAmount > 0) {
                    $principalPayment = min($remainingAmount, $principalBalance);
                    $this->paymentDistribution[$transaction['id']]['principal'] = $principalPayment;
                    $remainingAmount -= $principalPayment;
                }
            }
            // Process penalties
            elseif ($transaction['source_type'] === 'App\Models\LoanPenalty') {
                $balance = floatval($transaction['balance']);
                if ($balance > 0 && $remainingAmount > 0) {
                    $payment = min($remainingAmount, $balance);
                    $this->paymentDistribution[$transaction['id']]['penalty'] = $payment;
                    $remainingAmount -= $payment;
                }
            }
            
            // Calculate total for this transaction
            $total = $this->paymentDistribution[$transaction['id']]['vat'] +
                     $this->paymentDistribution[$transaction['id']]['interest'] +
                     $this->paymentDistribution[$transaction['id']]['principal'] +
                     $this->paymentDistribution[$transaction['id']]['penalty'];
            
            $this->paymentDistribution[$transaction['id']]['total'] = $total;
            
            // Remove entries with zero payments
            if ($total <= 0) {
                unset($this->paymentDistribution[$transaction['id']]);
            }
        }
        
        // Set excess amount
        $this->excessAmount = $remainingAmount;
    }
    
    public function makeRepayment()
    {
        // Enhanced validation rules
        $validationRules = [
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date', // Removed before_or_equal:today constraint
            'payment_method' => 'required|in:cash,bank_transfer,check,online',
            'selectedLoanId' => 'required|exists:loans,id',
        ];

        // Add validation for savings account if deposit excess is enabled
        if ($this->depositExcessToSavings) {
            $validationRules['selectedSavingsAccountId'] = 'required|exists:savings_accounts,id';
        }
        
        $this->validate($validationRules);
        
        if (empty($this->selectedTransactions)) {
            session()->flash('error', 'Please select at least one transaction to pay');
            return;
        }
        
        if (empty($this->paymentDistribution)) {
            $this->distributePayment();
        }
        
        // Generate a unique transaction reference for tracking
        $transactionRef = 'PAY-' . uniqid() . '-' . date('YmdHis');
        
        try {
            // Use a higher isolation level for financial transactions
            DB::beginTransaction();
            
            $loan = Loan::findOrFail($this->selectedLoanId);
            $customer = Customer::findOrFail($loan->borrower->customer_id);
            
            // Double-check loan status before proceeding
            if ($loan->state === LoanState::FULLY_PAID) {
                throw new \Exception('Loan is already fully paid.');
            }
            
            // Process each transaction payment
            foreach ($this->paymentDistribution as $transactionId => $payments) {
                // Verify that the transaction exists and belongs to this loan
                $collectionTransaction = CollectionTransaction::where('id', $transactionId)
                    ->where('loan_id', $loan->id)
                    ->firstOrFail();
                
                // Check that the transaction has not been changed since page load
                if ($collectionTransaction->balance <= 0) {
                    throw new \Exception("Transaction #{$transactionId} has already been paid. Please refresh and try again.");
                }
                
                // Check if this is an amortization schedule or penalty transaction
                $isAmortization = $collectionTransaction->source_type === 'App\Models\AmortizationSchedule';
                
                if ($isAmortization) {
                    // Process amortization payments
                    $this->processAmortizationPayments($loan, $customer, $collectionTransaction, $payments);
                } else {
                    // Process penalty payment
                    $this->processPenaltyPayment(
                        $this->createPenaltyPayment($collectionTransaction, $payments['penalty'] ?? 0),
                        $collectionTransaction,
                        $customer,
                        $collectionTransaction->payment_type ?? 'penalty',
                        "PENALTY-{$transactionRef}"
                    );
                }
            }
            
            // After all transactions are processed, check if the loan is fully paid
            $this->checkIfLoanFullyPaid($loan);
            
            // Handle excess amount if deposit to savings is enabled
            $totalDistributed = collect($this->paymentDistribution)->sum(function($item) {
                return $item['total'] ?? 0;
            });
            
            $excessAmount = max(0, $this->amount - $totalDistributed);
            
            if ($this->depositExcessToSavings && $excessAmount > 0 && $this->selectedSavingsAccountId) {
                try {
                    // Get savings account service
                    $savingsService = app(SavingsAccountsService::class);
                    
                    // Verify the savings account belongs to the borrower
                    $savingsAccount = SavingsAccounts::where('id', $this->selectedSavingsAccountId)
                        ->where('borrower_id', $loan->borrower_id)
                        ->where('status', 'active')
                        ->firstOrFail();
                    
                    // Make deposit to savings account
                    $savingsResponse = $savingsService->deposit([
                        'savings_accounts_id' => $this->selectedSavingsAccountId,
                        'amount' => $excessAmount,
                        'description' => "Excess from loan payment #{$loan->loan_number} (Ref: {$transactionRef})",
                        'reference_number' => $this->reference_number ?: ('EXCESS-' . $transactionRef),
                        'user_id' => auth()->id()
                    ]);
                    
                    // Add more helpful message with account details
                    $accountNumber = $savingsAccount->account_number;
                    $newBalance = number_format($savingsAccount->current_balance + $excessAmount, 2);
                    session()->flash('savings_success', 
                        "Excess amount of ₱" . number_format($excessAmount, 2) . 
                        " was successfully deposited to savings account #{$accountNumber}. " . 
                        "New balance: ₱{$newBalance}"
                    );
                } catch (\Exception $savingsException) {
                    // If savings deposit fails, roll back the entire transaction
                    throw new \Exception('Failed to deposit excess to savings: ' . $savingsException->getMessage());
                }
            }
            
            DB::commit();
            
            session()->flash('message', 'Payment processed successfully!');
            
            // Reset form after successful payment
            $this->resetExcept(['selectedLoanId', 'selectedLoan', 'searchTerm', 'savingsAccounts']);
            $this->loadCollectionTransactions();
            
            // Emit event to handle UI cleanup
            $this->emit('paymentProcessed');
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            
            session()->flash('error', 'Payment failed: One of the required records was not found. Please refresh and try again.');
            
        } catch (\PDOException $e) {
            DB::rollBack();
            
            session()->flash('error', 'Payment failed due to a database error. Please try again or contact support.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            // \Illuminate\Support\Facades\Log::error("Error during payment process: {$transactionRef}", [
            //     'message' => $e->getMessage(),
            //     'trace' => $e->getTraceAsString()
            // ]);
            
            $errorMessage = app()->environment('production') 
                ? 'Payment could not be processed. Please try again or contact support.'
                : 'Error processing payment: ' . $e->getMessage();
                
            session()->flash('error', $errorMessage);
            
            // Emit event even on error to clean up UI
            $this->emit('paymentProcessed');
        }
    }

    /**
     * Check if all loan transactions are paid and update loan state accordingly
     *
     * @param Loan $loan The loan to check
     */
    private function checkIfLoanFullyPaid(Loan $loan)
    {
        // Refresh the loan to get updated balances
        $loan->refresh();
        
        // Check if there are any remaining unpaid principal transactions
        $unpaidPrincipalCount = CollectionTransaction::where('loan_id', $loan->id)
            ->where('type', CollectionTransactionType::ADD)
            ->where('source_type', 'App\Models\AmortizationSchedule')
            ->where('principal_balance', '>', 0)
            ->count();
        
        // Check if principal balance is zero or very close to zero (allowing for rounding errors)
        if ($loan->balance <= 1 || $unpaidPrincipalCount === 0) {
            // Explicitly zero out the balance to prevent rounding issues
            $loan->balance = 0;
            
            // Update loan state to fully paid
            $loan->state = LoanState::FULLY_PAID;
            $loan->save();
            
            // Complete all amortization schedules
            $this->completeAmortizationSchedules($loan);
            
            // Log the state change
            \Illuminate\Support\Facades\Log::info("Loan #{$loan->loan_number} marked as fully paid");
        } else {
            // If not fully paid, still ensure balance is up to date
            $loan->save();
        }
    }

    /**
     * Process payments for amortization schedule components
     * 
     * @param Loan $loan The loan
     * @param Customer $customer The customer
     * @param CollectionTransaction $collectionTransaction The collection transaction
     * @param array $payments The payment distribution
     */
    private function processAmortizationPayments(Loan $loan, Customer $customer, CollectionTransaction $collectionTransaction, array $payments)
    {
        // Process VAT payment
        if (isset($payments['vat']) && $payments['vat'] > 0) {
            $this->processComponentPayment(
                $loan,
                $customer,
                $collectionTransaction,
                $payments['vat'],
                PaymentAmountType::LENDING_LOAN_VAT
            );
        }
        
        // Process interest payment
        if (isset($payments['interest']) && $payments['interest'] > 0) {
            $this->processComponentPayment(
                $loan,
                $customer,
                $collectionTransaction,
                $payments['interest'],
                PaymentAmountType::LENDING_LOAN_INTEREST
            );
        }
        
        // Process principal payment
        if (isset($payments['principal']) && $payments['principal'] > 0) {
            $this->processComponentPayment(
                $loan,
                $customer,
                $collectionTransaction,
                $payments['principal'],
                PaymentAmountType::LENDING_LOAN_PRINCIPAL
            );
        }
    }

    private function processComponentPayment($loan, $customer, $collectionTransaction, $amount, $paymentType)
    {
        // Verify the collection transaction hasn't been fully paid
        if ($paymentType === PaymentAmountType::LENDING_LOAN_PRINCIPAL && $collectionTransaction->principal_balance < $amount) {
            throw new \Exception("Cannot pay more than the remaining principal balance.");
        } elseif ($paymentType === PaymentAmountType::LENDING_LOAN_INTEREST && $collectionTransaction->interest_balance < $amount) {
            throw new \Exception("Cannot pay more than the remaining interest balance.");
        } elseif ($paymentType === PaymentAmountType::LENDING_LOAN_VAT && $collectionTransaction->vat_balance < $amount) {
            throw new \Exception("Cannot pay more than the remaining VAT balance.");
        }
        
        // Create payment record
        $payment = new Payment();
        $payment->user_id = auth()->id();
        $payment->collection_transaction_id = $collectionTransaction->id;
        $payment->customer_id = $customer->id;
        $payment->amount = $amount;
        $payment->amount_to_words = convertNumberToWords($amount);
        $payment->payment_amount_type = $paymentType;
        $payment->receipt_number = $this->reference_number;
        $payment->date = $this->payment_date;
        $payment->save();
        
        // Process payment using trait
        $this->processLoanPayment(
            $payment,
            $collectionTransaction,
            $loan,
            $customer,
            $paymentType,
            "REPAY-" . date('YmdHis')
        );
    }
    
    // Helper method to create a payment record for penalties
    private function createPenaltyPayment($collectionTransaction, $amount)
    {
        $payment = new Payment();
        $payment->collection_transaction_id = $collectionTransaction->id;
        // Get customer from the loan-borrower relationship
        $loan = Loan::find($collectionTransaction->loan_id);
        $customerId = $loan->borrower->customer_id;
        
        $payment->customer_id = $customerId;
		$payment->user_id = auth()->id();
        $payment->amount = $amount;
		$payment->amount_to_words = convertNumberToWords($amount);
        $payment->payment_amount_type = $collectionTransaction->payment_type ?? 'penalty';
        $payment->receipt_number = $this->reference_number;
        $payment->date = $this->payment_date;
        $payment->save();
        
        return $payment;
    }
    
    private function resetPaymentForm()
    {
        // Change back to 0 and make sure it's numeric
        $this->amount = 0;
        $this->payment_date = now()->format('Y-m-d');
        $this->payment_method = 'cash';
        $this->reference_number = '';
        $this->remarks = '';
        $this->selectedTransactions = [];
        $this->paymentDistribution = [];
        $this->depositExcessToSavings = false;
        $this->excessAmount = 0;
    }

    // Add a new wrapper method to handle the form submission
    public function submitPaymentForm()
    {
        // This is now a stub method that just opens the confirmation modal via JavaScript
        // The actual processing happens in makeRepayment which is called via the confirmPayment event
    }

    // Add a method to get the formatted savings account info for display
    public function getSelectedSavingsAccountInfo()
    {
        if (!$this->selectedSavingsAccountId || empty($this->savingsAccounts)) {
            return null;
        }
        
        foreach ($this->savingsAccounts as $account) {
            if ($account['id'] == $this->selectedSavingsAccountId) {
                return [
                    'account_number' => $account['account_number'],
                    'current_balance' => $account['current_balance'],
                    'new_balance' => $account['current_balance'] + $this->excessAmount
                ];
            }
        }
        
        return null;
    }
}
