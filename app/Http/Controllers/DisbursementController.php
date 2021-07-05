<?php

namespace App\Http\Controllers;

use App\Models\Payable;
use App\Enums\PayableTransaction;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
    public function create(Payable $payable, PayableTransaction $payableTransaction)
    {
        $payableTransactions = PayableTransaction::getValues();

        return view('disbursement.create', compact('payable', 'payableTransaction', 'payableTransactions'));
    }
}
