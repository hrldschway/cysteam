<?php

namespace App\Http\Controllers;

use App\Models\CancelTransaction;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PettyCash;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;

class PayableTransactionController extends Controller
{
  use PayableTransactionTrait;

    public function index()
    {
        return view('payable_transaction.index');
    }

    public function attachPettyCash(Payable $payable, PayableTransaction $payableTransaction)
    {
        $pettyCashes = PettyCash::where('is_finished', false)->get();

        return view('payable_transaction.attach.petty_cash', compact('payable', 'payableTransaction', 'pettyCashes'));
    }

    public function attachPettyCashStore(Request $request, Payable $payable, PayableTransaction $payableTransaction)
    {
        $pettyCash = PettyCash::find($request->petty_cash);

        $pettyCash->disbursements()->attach($payableTransaction->source->id);

        if ($pettyCash->difference <= 0) {
            $pettyCash->is_finished = true;
            $pettyCash->save();
        }

        return redirect()->route('payables.transactions', $payable->id)->withStatus('Petty cash was attached!');
    }

    public function cancel(Payable $payable, PayableTransaction $payableTransaction)
    {
      if ($payableTransaction->balance > 0) {
        $cancelTransaction = new CancelTransaction();
        $cancelTransaction->user_id = auth()->user()->id;
        $cancelTransaction->source_id = $payableTransaction->id;
        $cancelTransaction->source_type = get_class($payableTransaction);
        $cancelTransaction->save();

        $amount = $payableTransaction->balance ? $payableTransaction->balance : $payableTransaction->amount;

        $this->createPayableTransaction($cancelTransaction, $payable->id, $amount, 'cancel', null, null, $payableTransaction->id);

        $payableTransaction->balance = 0;
        $payableTransaction->remarks = $payableTransaction->remarks ? $payableTransaction->remarks . ' (Cancelled)' : 'Cancelled';
        $payableTransaction->save();

        return redirect()->route('payables.transactions', $payable->id)->withStatus('Transaction was canceled!');
      } else {
        return redirect()->route('payables.transactions', $payable->id)->withStatus('Transaction was not canceled!');
      }
    }
}
