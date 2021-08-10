<?php

namespace App\Http\Controllers;

use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PettyCash;
use Illuminate\Http\Request;

class PayableTransactionController extends Controller
{
    public function index()
    {
        return view('payable_transaction.index');
    }

    public function attachPettyCash(Payable $payable, PayableTransaction $payableTransaction)
    {
        $pettyCashes = PettyCash::all()
                            ->filter(function ($query) {
                                return $query->difference > 0;
                            });

        return view('payable_transaction.attach.petty_cash', compact('payable', 'payableTransaction', 'pettyCashes'));
    }

    public function attachPettyCashStore(Request $request, Payable $payable, PayableTransaction $payableTransaction)
    {
        $pettyCash = PettyCash::find($request->petty_cash);

        $pettyCash->disbursements()->attach($payableTransaction->source->id);

        return redirect()->route('payables.transactions', $payable->id)->withStatus('Petty cash was attached!');
    }
}
