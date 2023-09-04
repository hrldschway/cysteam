<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CashFlowController extends Controller
{
    public function index()
    {
        return view('accounting.cash_flow');
    }
}
