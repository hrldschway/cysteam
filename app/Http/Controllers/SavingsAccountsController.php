<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccounts;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SavingsAccountsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $savingsAccounts = SavingsAccounts::with('accountType')->paginate(15);
        
        return view('savings-accounts.index', compact('savingsAccounts'));
    }

    /**
     * Display the specified savings account details.
     *
     * @param  \App\Models\SavingsAccounts  $savingsAccount
     * @return \Illuminate\Http\Response
     */
    public function show(SavingsAccounts $savingsAccount)
    {
        // Just pass the account to the view
        // The Livewire component will handle loading the data
        return view('savings-accounts.show', compact('savingsAccount'));
    }
    
    /**
     * Display the account statement.
     *
     * @param  \App\Models\SavingsAccounts  $savingsAccount
     * @return \Illuminate\Http\Response
     */
    public function statement(Request $request, SavingsAccounts $savingsAccount)
    {
        $account = $savingsAccount;
        $startDate = $request->input('start_date', now()->subMonths(3)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Modify the end date to include the entire day by setting time to 23:59:59
        $endDateWithTime = Carbon::parse($endDate)->endOfDay();
        
        $transactions = $account->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDateWithTime])
            ->orderBy('transaction_date', 'asc')
            ->get();
            
        return view('savings-accounts.statement', compact('account', 'transactions', 'startDate', 'endDate'));
    }
}
