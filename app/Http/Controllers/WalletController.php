<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        return view('wallet.index');
    }

    public function transactions(Wallet $wallet)
    {
        return view('wallet.transactions', compact('wallet'));
    }
}
