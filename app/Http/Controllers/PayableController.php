<?php

namespace App\Http\Controllers;

use App\Exports\PayableTransactionExport;
use App\Exports\PayableExport;
use App\Models\Payable;
use App\Models\PayableTransaction;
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

    public function histories(Payable $payable, PayableTransaction $payableTransaction)
    {
        $disbursements = PayableTransaction::where('reference_id', $payableTransaction->id)->where('source_type', 'App\Models\Disbursement')->get();

        return view('payable.history', compact('payable', 'payableTransaction', 'disbursements'));
    }

    public function exportPayableTransaction(Request $request)
    {
        return new PayableTransactionExport($request);
    }

    public function exportPayable()
    {
        return new PayableExport();
    }
}
