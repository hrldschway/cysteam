<?php

namespace App\Http\Livewire\SavingsAccounts;

use App\Models\SavingsAccounts;
use App\Models\SavingsTransaction;
use App\Models\SavingsAccountType;
use Carbon\Carbon;
use Livewire\Component;

class SavingsAccountSummary extends Component
{
    public $customerId = null;
    public $totalSavings = 0;
    public $totalInterestEarned = 0;
    public $accountCount = 0;
    public $depositCount = 0;
    public $withdrawalCount = 0;
    public $avgBalance = 0;
    public $savingsGrowth = [];
    public $monthlyDeposits = [];
    public $accountTypes = [];
    public $hasSavingsAccount = false;
    public $chartPeriod = '6months'; // Default to 6 months
    public $isLoading = false;
    
    protected $listeners = ['refreshCharts'];

    public function mount($customerId = null, $period = null)
    {
        $this->customerId = $customerId;
        if ($period) {
            $this->chartPeriod = $period;
        }
        $this->loadSummaryData();
    }

    public function loadSummaryData()
    {
        // Check if we have a customer ID
        if ($this->customerId) {
            // Get all savings accounts for this customer
            $accounts = SavingsAccounts::where('customer_id', $this->customerId)
                ->get();
                
            $this->hasSavingsAccount = $accounts->count() > 0;
            
            if ($this->hasSavingsAccount) {
                $this->totalSavings = $accounts->sum('current_balance');
                $this->accountCount = $accounts->count();
                
                // Get transactions for these accounts
                $accountIds = $accounts->pluck('id')->toArray();
                
                // Calculate statistics based on all accounts for this customer
                $this->calculateStatistics($accountIds);
                
                // Get monthly savings data for chart
                $this->loadChartData($accountIds);
            }
        }

  private function calculateStatistics($accountIds)
  {
    // Total interest earned
    $this->totalInterestEarned = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
      ->where('transaction_type', 'interest')
      ->sum('amount');

    // Transaction counts
    $this->depositCount = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
      ->where('transaction_type', 'deposit')
      ->count();

    $this->withdrawalCount = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
      ->where('transaction_type', 'withdrawal')
      ->count();

    // Average balance
    if ($this->accountCount > 0) {
      $this->avgBalance = $this->totalSavings / $this->accountCount;
    }
    
    private function calculateStatistics($accountIds)
    {
        // Total interest earned
        $this->totalInterestEarned = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_type', 'interest')
            ->sum('amount');
        
        // Transaction counts
        $this->depositCount = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_type', 'deposit')
            ->count();
        
        $this->withdrawalCount = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_type', 'withdrawal')
            ->count();
        
        // Average balance
        if ($this->accountCount > 0) {
            $this->avgBalance = $this->totalSavings / $this->accountCount;
        }
    }
    
    public function setChartPeriod($period)
    {
        $this->isLoading = true;
        $this->chartPeriod = $period;
        
        $accountIds = [];
        
        if ($this->customerId) {
            // Get all accounts for this customer
            $accountIds = SavingsAccounts::where('customer_id', $this->customerId)
                ->pluck('id')
                ->toArray();
        }
        
        if (count($accountIds) > 0) {
            $this->loadChartData($accountIds);
        }

  public function setChartPeriod($period)
  {
    // $this->isLoading = true;
    $this->chartPeriod = $period;

    $accountIds = [];

    if ($this->customerId) {
      // Get all accounts for this customer
      $accountIds = SavingsAccounts::where('customer_id', $this->customerId)
        ->pluck('id')
        ->toArray();
    }

    public function refreshCharts()
    {
        $this->isLoading = true;
        
        $accountIds = [];
        
        if ($this->customerId) {
            // Get all accounts for this customer
            $accountIds = SavingsAccounts::where('customer_id', $this->customerId)
                ->pluck('id')
                ->toArray();
        }
        
        if (count($accountIds) > 0) {
            $this->loadChartData($accountIds);
        }
        
        $this->isLoading = false;
    }
    
    private function loadChartData($accountIds)
    {
        // Determine date range based on selected period
        $months = $this->getMonthsCount();
        $startDate = Carbon::now()->subMonths($months)->startOfMonth();
        
        // Initialize with all months in the period
        $monthlyBalances = [];
        $monthlyDeposits = [];
        
        for ($i = $months; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('M Y');
            $monthlyBalances[$month] = 0;
            $monthlyDeposits[$month] = 0;
        }
        
        // Get starting balance (balance before our date range)
        $startingBalance = 0;
        foreach ($accountIds as $accountId) {
            $lastTransactionBeforeRange = SavingsTransaction::where('savings_accounts_id', $accountId)
                ->where('transaction_date', '<', $startDate)
                ->orderBy('transaction_date', 'desc')
                ->first();
            
            if ($lastTransactionBeforeRange) {
                $startingBalance += $lastTransactionBeforeRange->new_balance;
            }
        }
        
        // First month starts with the starting balance
        $firstMonth = Carbon::now()->subMonths($months)->format('M Y');
        $monthlyBalances[$firstMonth] = $startingBalance;
        
        // Get all transactions in the date range
        $transactions = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_date', '>=', $startDate)
            ->orderBy('transaction_date')
            ->get();
        
        // Debug: Check if we have transactions
        if ($transactions->isEmpty()) {
            // Add a placeholder value so chart isn't completely empty
            $currentMonth = Carbon::now()->format('M Y');
            foreach ($accountIds as $accountId) {
                $account = SavingsAccounts::find($accountId);
                if ($account) {
                    $monthlyBalances[$currentMonth] += $account->current_balance;
                }
            }
        } else {
            // Calculate running balance and monthly deposits
            $runningBalanceByAccount = [];
            
            // Initialize running balances with starting balances for each account
            foreach ($accountIds as $accountId) {
                $runningBalanceByAccount[$accountId] = 0;
                
                // Get the most recent balance before our start date
                $lastTransactionBeforeRange = SavingsTransaction::where('savings_accounts_id', $accountId)
                    ->where('transaction_date', '<', $startDate)
                    ->orderBy('transaction_date', 'desc')
                    ->first();
                    
                if ($lastTransactionBeforeRange) {
                    $runningBalanceByAccount[$accountId] = $lastTransactionBeforeRange->new_balance;
                }
            }
            
            // Group transactions by month
            $transactionsByMonth = [];
            foreach ($transactions as $transaction) {
                $month = Carbon::parse($transaction->transaction_date)->format('M Y');
                if (!isset($transactionsByMonth[$month])) {
                    $transactionsByMonth[$month] = [];
                }
                $transactionsByMonth[$month][] = $transaction;
                
                // Sum up deposits by month
                if ($transaction->transaction_type == 'deposit') {
                    $monthlyDeposits[$month] += $transaction->amount;
                }
                
                // Update running balance for this account
                $runningBalanceByAccount[$transaction->savings_accounts_id] = $transaction->new_balance;
            }
            
            // Calculate total balance for each month
            foreach ($monthlyBalances as $month => $balance) {
                // For months with transactions, sum up the latest balance of each account
                if (isset($transactionsByMonth[$month])) {
                    $monthlyBalances[$month] = array_sum($runningBalanceByAccount);
                } else {
                    // For months without transactions, use the running balance from the previous month
                    $previousMonth = Carbon::createFromFormat('M Y', $month)->subMonth()->format('M Y');
                    if (isset($monthlyBalances[$previousMonth])) {
                        $monthlyBalances[$month] = $monthlyBalances[$previousMonth];
                    } else {
                        $monthlyBalances[$month] = array_sum($runningBalanceByAccount);
                    }
                }
            }
        }
        
        // Format data for charts
        $this->savingsGrowth = [
            'months' => array_keys($monthlyBalances),
            'balances' => array_values($monthlyBalances)
        ];
        
        $this->monthlyDeposits = [
            'months' => array_keys($monthlyDeposits),
            'deposits' => array_values($monthlyDeposits)
        ];
    }
    
    private function getMonthsCount()
    {
        switch ($this->chartPeriod) {
            case '3months':
                return 3;
            case '6months':
                return 6;
            case '12months':
                return 12;
            case 'ytd':
                return Carbon::now()->month - 1; // YTD (months elapsed in current year)
            default:
                return 6; // Default to 6 months
        }
    }

    // $this->isLoading = false;
    // dump('set chart completed');
  }

  public function refreshCharts()
  {
    $this->isLoading = true;

    $accountIds = [];

    if ($this->customerId) {
      // Get all accounts for this customer
      $accountIds = SavingsAccounts::where('customer_id', $this->customerId)
        ->pluck('id')
        ->toArray();
    }

    if (count($accountIds) > 0) {
      $this->loadChartData($accountIds);
    }

    $this->isLoading = false;
  }

  private function loadChartData($accountIds)
  {
    // Determine date range based on selected period
    $months = $this->getMonthsCount();
    $startDate = Carbon::now()->subMonths($months)->startOfMonth();

    // Initialize with all months in the period
    $monthlyBalances = [];
    $monthlyDeposits = [];

    for ($i = $months; $i >= 0; $i--) {
      $month = Carbon::now()->subMonths($i)->format('M Y');
      $monthlyBalances[$month] = 0;
      $monthlyDeposits[$month] = 0;
    }

    // Get starting balance (balance before our date range)
    $startingBalance = 0;
    foreach ($accountIds as $accountId) {
      $lastTransactionBeforeRange = SavingsTransaction::where('savings_accounts_id', $accountId)
        ->where('transaction_date', '<', $startDate)
        ->orderBy('transaction_date', 'desc')
        ->first();

      if ($lastTransactionBeforeRange) {
        $startingBalance += $lastTransactionBeforeRange->new_balance;
      }
    }

    // First month starts with the starting balance
    $firstMonth = Carbon::now()->subMonths($months)->format('M Y');
    $monthlyBalances[$firstMonth] = $startingBalance;

    // Get all transactions in the date range
    $transactions = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
      ->where('transaction_date', '>=', $startDate)
      ->orderBy('transaction_date')
      ->get();

    // Debug: Check if we have transactions
    if ($transactions->isEmpty()) {
      // Add a placeholder value so chart isn't completely empty
      $currentMonth = Carbon::now()->format('M Y');
      foreach ($accountIds as $accountId) {
        $account = SavingsAccounts::find($accountId);
        if ($account) {
          $monthlyBalances[$currentMonth] += $account->current_balance;
        }
      }
    } else {
      // Calculate running balance and monthly deposits
      $runningBalanceByAccount = [];

      // Initialize running balances with starting balances for each account
      foreach ($accountIds as $accountId) {
        $runningBalanceByAccount[$accountId] = 0;

        // Get the most recent balance before our start date
        $lastTransactionBeforeRange = SavingsTransaction::where('savings_accounts_id', $accountId)
          ->where('transaction_date', '<', $startDate)
          ->orderBy('transaction_date', 'desc')
          ->first();

        if ($lastTransactionBeforeRange) {
          $runningBalanceByAccount[$accountId] = $lastTransactionBeforeRange->new_balance;
        }
      }

      // Group transactions by month
      $transactionsByMonth = [];
      foreach ($transactions as $transaction) {
        $month = Carbon::parse($transaction->transaction_date)->format('M Y');
        if (!isset($transactionsByMonth[$month])) {
          $transactionsByMonth[$month] = [];
        }
        $transactionsByMonth[$month][] = $transaction;

        // Sum up deposits by month
        if ($transaction->transaction_type == 'deposit') {
          $monthlyDeposits[$month] += $transaction->amount;
        }

        // Update running balance for this account
        $runningBalanceByAccount[$transaction->savings_accounts_id] = $transaction->new_balance;
      }

      // Calculate total balance for each month
      foreach ($monthlyBalances as $month => $balance) {
        // For months with transactions, sum up the latest balance of each account
        if (isset($transactionsByMonth[$month])) {
          $monthlyBalances[$month] = array_sum($runningBalanceByAccount);
        } else {
          // For months without transactions, use the running balance from the previous month
          $previousMonth = Carbon::createFromFormat('M Y', $month)->subMonth()->format('M Y');
          if (isset($monthlyBalances[$previousMonth])) {
            $monthlyBalances[$month] = $monthlyBalances[$previousMonth];
          } else {
            $monthlyBalances[$month] = array_sum($runningBalanceByAccount);
          }
        }
      }
    }

    // Format data for charts
    $this->savingsGrowth = [
      'months' => array_keys($monthlyBalances),
      'balances' => array_values($monthlyBalances)
    ];

    $this->monthlyDeposits = [
      'months' => array_keys($monthlyDeposits),
      'deposits' => array_values($monthlyDeposits)
    ];

    // dump($this->savingsGrowth);
    // dump($this->monthlyDeposits);
    $this->dispatchBrowserEvent('refreshCharts', [
      'savingsGrowth' => $this->savingsGrowth,
      'monthlyDeposits' => $this->monthlyDeposits
    ]);
  }

  private function getMonthsCount()
  {
    switch ($this->chartPeriod) {
      case '3months':
        return 3;
      case '6months':
        return 6;
      case '12months':
        return 12;
      case 'ytd':
        return Carbon::now()->month - 1; // YTD (months elapsed in current year)
      default:
        return 6; // Default to 6 months
    }
  }

  public function render()
  {
    return view('livewire.savings-accounts.savings-account-summary');
  }
}
