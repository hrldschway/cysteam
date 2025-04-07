<?php

namespace App\Http\Controllers;

use App\Models\SavingsTransaction;
use Illuminate\Http\Request;

class SavingsTransactionController extends Controller
{
    /**
     * Display a listing of the savings transactions.
     */
    public function index()
    {
        $transactions = SavingsTransaction::with(['user', 'savingsAccount'])->latest('transaction_date')->paginate(15);
        
        return view('savings-transactions.index', compact('transactions'));
    }
}
