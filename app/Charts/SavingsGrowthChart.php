<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\SavingsAccounts;
use App\Models\SavingsTransaction;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class SavingsGrowthChart extends BaseChart
{
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $borrowerId = $request->borrower_id;
        $period = $request->period ?? '6months';
        
        // Determine date range based on period
        $months = $this->getMonthsCount($period);
        $startDate = Carbon::now()->subMonths($months)->startOfMonth();
        
        // Get account IDs for this borrower
        $accountIds = SavingsAccounts::where('borrower_id', $borrowerId)
            ->where('status', 'active')
            ->pluck('id')
            ->toArray();
            
        if (empty($accountIds)) {
            return Chartisan::build()->labels([])->dataset('Balance', []);
        }
            
        // Get all transactions in the date range
        $transactions = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_date', '>=', $startDate)
            ->orderBy('transaction_date')
            ->get();
        
        // Initialize with all months in the period
        $monthlyBalances = [];
        
        for ($i = $months; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('M Y');
            $monthlyBalances[$month] = 0;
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
        
        // Calculate balances by month
        foreach ($transactions as $transaction) {
            $month = Carbon::parse($transaction->transaction_date)->format('M Y');
            
            if ($transaction->savings_accounts_id) {
                $account = SavingsAccounts::find($transaction->savings_accounts_id);
                if ($account) {
                    $monthlyBalances[$month] = $account->current_balance;
                }
            }
        }
        
        $months = array_keys($monthlyBalances);
        $balances = array_values($monthlyBalances);
        
        return Chartisan::build()
            ->labels($months)
            ->dataset('Balance', $balances);
    }
    
    private function getMonthsCount($period)
    {
        switch ($period) {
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
}
