<?php

namespace App\Services\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Models\SavingsTransaction;
use App\Models\SavingsAccountType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class SavingsAccountsService
{
    /**
     * Create a new savings account
     *
     * @param array $data Account creation data
     * @return SavingsAccounts
     * @throws Exception
     */
    public function createAccount(array $data): SavingsAccounts
    {
        try {
            return DB::transaction(function () use ($data) {
                // Validate required fields
                if (empty($data['user_id'])) {
                    throw new Exception('User ID is required');
                }

                if (empty($data['customer_id'])) {
                    throw new Exception('Customer id is required');
                }

                if (empty($data['type_id'])) {
                    throw new Exception('Account type is required');
                }
                
                // Check if account type exists
                $accountType = SavingsAccountType::find($data['type_id']);
                if (!$accountType) {
                    throw new Exception('Invalid account type selected');
                }

                // Generate unique account number if not provided
                if (empty($data['account_number'])) {
                    $data['account_number'] = $this->generateAccountNumber();
                } else {
                    // Check if account number already exists
                    $existingAccount = SavingsAccounts::where('account_number', $data['account_number'])->exists();
                    if ($existingAccount) {
                        throw new Exception('Account number already exists');
                    }
                }
                
                // Set default values
                $data['opening_date'] = $data['opening_date'] ?? now()->format('Y-m-d');
                
                // Use the consistent field name for initial balance
                $initialBalance = $data['initial_balance'] ?? 0;
                $data['current_balance'] = $initialBalance;
                $data['status'] = $data['status'] ?? 'active';
                
                // Check if initial deposit meets minimum balance requirement
                if ($accountType->minimum_balance && $initialBalance < $accountType->minimum_balance) {
                    throw new Exception("Initial deposit must be at least {$accountType->minimum_balance}");
                }
                
                // Create account
                $account = SavingsAccounts::create([
                    'user_id' => $data['user_id'],
                    'customer_id' => $data['customer_id'],
                    'borrower_id' => $data['borrower_id'] ?? null,
                    'type_id' => $data['type_id'],
                    'account_number' => $data['account_number'],
                    'opening_date' => $data['opening_date'],
                    'current_balance' => $initialBalance,
                    'status' => $data['status'],
                ]);
                
                // Create initial deposit transaction if balance > 0
                if ($initialBalance > 0) {
                    // Use createTransaction for consistency
                    $this->createTransaction([
                        'savings_accounts_id' => $account->id,
                        'transaction_type' => 'deposit',
                        'amount' => $initialBalance,
                        'description' => 'Initial deposit',
                        'reference_number' => 'INIT-' . $account->account_number,
                        'transaction_date' => now(),
                        'previous_balance' => 0, // Initial deposit starts from 0
                        'new_balance' => $initialBalance,
                        'user_id' => $data['user_id'],
                        'status' => 'completed'
                    ]);
                }
                
                return $account;
            });
        } catch (Exception $e) {
            Log::error('Account creation failed: ' . $e->getMessage(), [
                'data' => $data
            ]);
            
            throw new Exception('Failed to create savings account: ' . $e->getMessage());
        }
    }
    
    /**
     * Generate a unique account number
     *
     * @return string
     */
    protected function generateAccountNumber(): string
    {
        $prefix = 'SA';
        $unique = false;
        $accountNumber = '';
        
        while (!$unique) {
            $random = str_pad(mt_rand(1, 99999999), 8, '0', STR_PAD_LEFT);
            $accountNumber = $prefix . $random;
            
            $exists = SavingsAccounts::where('account_number', $accountNumber)->exists();
            if (!$exists) {
                $unique = true;
            }
        }
        
        return $accountNumber;
    }

    /**
     * Process a deposit transaction
     *
     * @param int $accountId
     * @param float $amount
     * @param int|null $userId ID of user performing the transaction
     * @return array
     * @throws Exception
     */
    public function processDeposit(int $accountId, float $amount, ?int $userId = null): array
    {
        if ($amount <= 0) {
            throw new Exception('Deposit amount must be greater than zero');
        }

        return $this->processTransaction($accountId, $amount, 'deposit', $userId);
    }

    /**
     * Process a withdrawal transaction
     *
     * @param int $accountId
     * @param float $amount
     * @param int|null $userId ID of user performing the transaction
     * @return array
     * @throws Exception
     */
    public function processWithdrawal(int $accountId, float $amount, ?int $userId = null): array
    {
        if ($amount <= 0) {
            throw new Exception('Withdrawal amount must be greater than zero');
        }

        $account = SavingsAccounts::findOrFail($accountId);
        
        // Check if account has sufficient balance
        if ($account->current_balance < $amount) {
            throw new Exception('Insufficient funds for withdrawal');
        }
        
        // Check if withdrawal will maintain minimum balance requirement
        if ($account->accountType && $account->accountType->minimum_balance) {
            $balanceAfterWithdrawal = $account->current_balance - $amount;
            if ($balanceAfterWithdrawal < $account->accountType->minimum_balance) {
                throw new Exception('Withdrawal would reduce balance below required minimum');
            }
        }

        return $this->processTransaction($accountId, $amount, 'withdrawal', $userId);
    }

    /**
     * Calculate and apply interest to an account
     *
     * @param int $accountId
     * @param int|null $userId ID of user performing the transaction
     * @return array
     * @throws Exception
     */
    public function calculateAndApplyInterest(int $accountId, ?int $userId = null): array
    {
        $account = SavingsAccounts::with('accountType')->findOrFail($accountId);
        
        if (!$account->accountType || !$account->accountType->interest_rate) {
            throw new Exception('No interest rate defined for this account type');
        }

        // Calculate interest amount based on current balance and interest rate
        $interestAmount = $account->current_balance * ($account->accountType->interest_rate / 100);
        
        // Round to 2 decimal places
        $interestAmount = round($interestAmount, 2);
        
        if ($interestAmount <= 0) {
            throw new Exception('Interest amount must be greater than zero');
        }

        return $this->processTransaction($accountId, $interestAmount, 'interest', $userId);
    }

    /**
     * Process a transaction and update account balance
     *
     * @param int $accountId
     * @param float $amount
     * @param string $transactionType
     * @param int|null $userId
     * @return array
     * @throws Exception
     */
    protected function processTransaction(int $accountId, float $amount, string $transactionType, ?int $userId = null): array
    {
        try {
            $result = DB::transaction(function () use ($accountId, $amount, $transactionType, $userId) {
                // Get the account
                $account = SavingsAccounts::findOrFail($accountId);
                
                // Calculate new balance
                $newBalance = $account->current_balance;
                if ($transactionType === 'deposit' || $transactionType === 'interest') {
                    $newBalance += $amount;
                } elseif ($transactionType === 'withdrawal') {
                    $newBalance -= $amount;
                }
                
                // Create transaction record
                $transaction = new SavingsTransaction();
                $transaction->user_id = $userId;
                $transaction->savings_accounts_id = $accountId;
                $transaction->transaction_type = $transactionType;
                $transaction->amount = $amount;
                $transaction->transaction_date = now();
                $transaction->save();
                
                // Update account balance
                $account->current_balance = $newBalance;
                $account->save();
                
                return [
                    'success' => true,
                    'transaction' => $transaction,
                    'account' => $account,
                    'message' => ucfirst($transactionType) . ' processed successfully'
                ];
            });
            
            return $result;
        } catch (Exception $e) {
            Log::error('Transaction processing failed: ' . $e->getMessage(), [
                'account_id' => $accountId,
                'amount' => $amount,
                'transaction_type' => $transactionType,
                'user_id' => $userId
            ]);
            
            throw new Exception('Transaction processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Create a new transaction.
     *
     * @param array $data
     * @return \App\Models\SavingsTransaction
     */
    protected function createTransaction(array $data)
    {
        return SavingsTransaction::create([
            'savings_accounts_id' => $data['savings_accounts_id'],
            'transaction_type' => $data['transaction_type'],
            'amount' => $data['amount'],
            'description' => $data['description'],
            'reference_number' => $data['reference_number'] ?? $this->generateReferenceNumber($data['transaction_type']),
            'transaction_date' => $data['transaction_date'] ?? now(),
            'previous_balance' => $data['previous_balance'],
            'new_balance' => $data['new_balance'],
            'user_id' => $data['user_id'] ?? auth()->id(),
        ]);
    }

    /**
     * Process a deposit.
     *
     * @param array $data
     * @return \App\Models\SavingsTransaction
     */
    public function deposit(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Make sure we're using savings_accounts_id consistently
            $account = SavingsAccounts::findOrFail($data['savings_accounts_id']);
            
            // Validate account status
            if ($account->status !== 'active') {
                throw new \Exception('Cannot deposit to an ' . $account->status . ' account.');
            }
            
            // Validate amount
            if ($data['amount'] <= 0) {
                throw new \Exception('Deposit amount must be greater than zero.');
            }
            
            $previousBalance = $account->current_balance;
            $newBalance = $previousBalance + $data['amount'];
            
            // Update account balance
            $account->current_balance = $newBalance;
            $account->save();
            
            // Create transaction record with consistently named field
            return $this->createTransaction([
                'savings_accounts_id' => $account->id, // Use savings_accounts_id consistently
                'transaction_type' => 'deposit',
                'amount' => $data['amount'],
                'description' => $data['description'] ?? 'Deposit transaction',
                'reference_number' => $data['reference_number'] ?? null,
                'transaction_date' => now(),
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'user_id' => $data['user_id'] ?? auth()->id(),
            ]);
        });
    }

    /**
     * Process a withdrawal.
     *
     * @param array $data
     * @return \App\Models\SavingsTransaction
     */
    public function withdraw(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Make sure we're using savings_accounts_id consistently
            $account = SavingsAccounts::with('accountType', 'borrower.loans')->findOrFail($data['savings_accounts_id']);
            
            // Validate account status
            if ($account->status !== 'active') {
                throw new \Exception('Cannot withdraw from an ' . $account->status . ' account.');
            }
            
            // Validate amount
            if ($data['amount'] <= 0) {
                throw new \Exception('Withdrawal amount must be greater than zero.');
            }
            
            // Check if withdrawal exceeds current balance
            if ($data['amount'] > $account->current_balance) {
                throw new \Exception('Insufficient funds. Current balance is ' . money($account->current_balance, 'PHP'));
            }
            
            // Check for active loans
            $hasActiveLoans = false;
            $withdrawalLimit = $account->current_balance;
            
            if ($account->borrower) {
                $activeLoans = $account->borrower->loans()
                    ->whereIn('state', ['open', 'restructured'])
                    ->where('balance', '>', 0)
                    ->count();
                
                if ($activeLoans > 0) {
                    $hasActiveLoans = true;
                    $withdrawalLimit = $account->current_balance * 0.5;
                    
                    if ($data['amount'] > $withdrawalLimit) {
                        throw new \Exception('Due to active loans, withdrawal is limited to 50% of current balance (' . money($withdrawalLimit, 'PHP') . ')');
                    }
                }
            }
            
            // Ensure minimum balance requirement is met
            $minBalance = $account->accountType->minimum_balance ?? 0;
            if (($account->current_balance - $data['amount']) < $minBalance) {
                throw new \Exception('Withdrawal would go below required minimum balance of ' . money($minBalance, 'PHP'));
            }
            
            $previousBalance = $account->current_balance;
            $newBalance = $previousBalance - $data['amount'];
            
            // Update account balance
            $account->current_balance = $newBalance;
            $account->save();
            
            // Create transaction record with consistently named field
            return $this->createTransaction([
                'savings_accounts_id' => $account->id, // Use savings_accounts_id consistently 
                'transaction_type' => 'withdrawal',
                'amount' => $data['amount'],
                'description' => $data['description'] ?? 'Withdrawal transaction',
                'reference_number' => $data['reference_number'] ?? null,
                'transaction_date' => now(),
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'user_id' => $data['user_id'] ?? auth()->id(),
            ]);
        });
    }

    /**
     * Generate a reference number.
     *
     * @param string $type
     * @return string
     */
    protected function generateReferenceNumber($type)
    {
        $prefix = substr(strtoupper($type), 0, 3) . '-';
        $timestamp = now()->format('YmdHis');
        $random = strtoupper(Str::random(4));
        
        return $prefix . $timestamp . $random;
    }
    
    /**
     * Add interest to an account.
     * 
     * @param \App\Models\SavingsAccounts $account
     * @param float $interestRate
     * @return \App\Models\SavingsTransaction|null
     */
    public function addInterest(SavingsAccounts $account, $interestRate = null)
    {
        return DB::transaction(function () use ($account, $interestRate) {
            if ($account->status !== 'active') {
                return null;
            }
            
            // Use given rate or get from account type
            $rate = $interestRate ?? ($account->accountType->interest_rate ?? 0);
            
            // Calculate interest
            $interest = $account->current_balance * ($rate / 100);
            
            // If no interest to add, return null
            if ($interest <= 0) {
                return null;
            }
            
            $previousBalance = $account->current_balance;
            $newBalance = $previousBalance + $interest;
            
            // Update account balance
            $account->current_balance = $newBalance;
            $account->save();
            
            // Create transaction record
            return $this->createTransaction([
                'savings_accounts_id' => $account->id,
                'transaction_type' => 'interest',
                'amount' => $interest,
                'description' => 'Interest credited at ' . $rate . '% rate',
                'reference_number' => 'INT-' . now()->format('YmdHis'),
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'user_id' => null, // System generated
            ]);
        });
    }
}