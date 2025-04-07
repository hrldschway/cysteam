<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\SavingsAccounts;
use App\Models\SavingsTransaction;
use Carbon\Carbon;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;

class MonthlyDepositsChart extends BaseChart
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
            return Chartisan::build()->labels([])->dataset('Deposits', []);
        }
            
        // Get all transactions in the date range
        $transactions = SavingsTransaction::whereIn('savings_accounts_id', $accountIds)
            ->where('transaction_date', '>=', $startDate)
            ->orderBy('transaction_date')
            ->get();
        
        // Initialize with all months in the period
        $monthlyDeposits = [];
        
        for ($i = $months; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('M Y');
            $monthlyDeposits[$month] = 0;
        }
        
        // Sum up deposits by month
        foreach ($transactions as $transaction) {
            $month = Carbon::parse($transaction->transaction_date)->format('M Y');
            
            if ($transaction->transaction_type == 'deposit') {
                $monthlyDeposits[$month] += $transaction->amount;
            }
        }
        
        $months = array_keys($monthlyDeposits);
        $deposits = array_values($monthlyDeposits);
        
        return Chartisan::build()
            ->labels($months)
            ->dataset('Deposits', $deposits);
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
