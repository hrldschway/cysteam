<?php

namespace App\Http\Controllers;

use App\Models\Disbursement;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PettyCash;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
      DB::transaction(function () use ($payable, $payableTransaction) {
        $disbursement = new Disbursement();
        $disbursement->partner_type = $payable->partner_type;
        $disbursement->partner_id = $payable->partner_id;
        $disbursement->user_id = auth()->user()->id;
        $disbursement->payable_transaction_id = $payableTransaction->id;

        if ($payableTransaction->source_type == App\Models\BadOrder::class || $payableTransaction->source_type == App\Models\Refund::class) {
          $disbursement->particulars = 'To cancel ' . $payableTransaction->source->remarks;

        } elseif ($payableTransaction->source_type == App\Models\PurchaseOrder::class) {
          $disbursement->particulars = 'To cancel ' . $payableTransaction->source->name . ($payableTransaction->source->purchase_order_no);

        } else {
          $disbursement->particulars = 'To cancel ' . $payableTransaction->source->particulars;
        }

        $disbursement->amount = $payableTransaction->balance ? $payableTransaction->balance : $payableTransaction->amount;
        $disbursement->save();

        $payableTransaction->balance = 0;
        $payableTransaction->remarks = $payableTransaction->remarks ? $payableTransaction->remarks . ' (Canceled)' : 'Canceled';
        $payableTransaction->save();

        $this->createPayableTransaction($disbursement, $payable->id, $disbursement->amount, 'cancel', null, $disbursement->particulars, $payableTransaction->id);
      });

      return redirect()->route('payables.transactions', $payable->id)->withStatus('Transaction was canceled!');
    }
}
