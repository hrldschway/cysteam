<?php

namespace App\Http\Controllers;

use App\Models\BadOrder;
use App\Models\BadOrderItem;
use Illuminate\Http\Request;

class BankTransactionController extends Controller
{
    public function index()
    {
        return view('bank_transaction.index');
    }
}
