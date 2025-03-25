<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccounts;
use Illuminate\Http\Request;

class SavingsAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('savings-accounts.index');
    }

    /**
     * Display the specified savings account.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            // Find the savings account using the ID instead of route model binding
            $account = SavingsAccounts::with(['accountType', 'user', 'customer', 'borrower.customer'])
                ->findOrFail($id);
			
            // Get recent transactions for this account (e.g., last 10)
            $transactions = $account->transactions()
                ->orderBy('transaction_date', 'desc')
                ->orderBy('id', 'desc')
                ->limit(10)
                ->get();
                
            // Pass both variables to the view
            return view('savings-accounts.show', [
                'account' => $account,
                'transactions' => $transactions,
            ]);
        } catch (\Exception $e) {
            // Redirect back with error message
            return redirect()->route('savings-accounts.index')
                ->with('error', 'Error loading savings account: ' . $e->getMessage());
        }
    }

    /**
     * Generate an account statement for the specified savings account.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function statement($id, Request $request)
    {
        // Find the account by ID
        $account = SavingsAccounts::findOrFail($id);

        $startDate = $request->has('start_date') ? $request->start_date : now()->subMonths(1)->format('Y-m-d');
        $endDate = $request->has('end_date') ? $request->end_date : now()->format('Y-m-d');
        
        // Get transactions within the date range, ordered by date
        $transactions = $account->transactions()
            ->whereDate('transaction_date', '>=', $startDate)
            ->whereDate('transaction_date', '<=', $endDate)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        
        return view('savings-accounts.statement', compact('account', 'transactions', 'startDate', 'endDate'));
    }
}