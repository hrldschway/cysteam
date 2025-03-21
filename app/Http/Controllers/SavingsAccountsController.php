<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccounts;
use Illuminate\Http\Request;

class SavingsAccountsController extends Controller
{
    /**
     * Display a listing of the savings accounts.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $savingsAccounts = SavingsAccounts::with(['user', 'accountType'])->get();
        
        return view('savings-accounts.index', compact('savingsAccounts'));
    }
}
