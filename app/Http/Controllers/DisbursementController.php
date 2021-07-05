<?php

namespace App\Http\Controllers;

use App\Enums\PayableTransaction;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
    public function create()
    {
        $payableTransactions = PayableTransaction::getValues();

        return view('disbursement.create', compact('payableTransactions'));
    }
}
