<?php

namespace App\Http\Controllers;

use App\Exports\PayableTransactionExport;
use App\Exports\PayableExport;
use App\Models\Payable;
use Illuminate\Http\Request;

class PayableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('payable.index');
    }

    public function transactions(Payable $payable)
    {
        return view('payable.transactions', compact('payable'));
    }

    public function exportPayableTransaction(Request $request)
    {
        return new PayableTransactionExport($request);
    }

    public function exportPayable(Request $request)
    {
        return new PayableExport($request);
    }
}
