<?php

namespace App\Http\Controllers;

use App\Http\Requests\PettyCashRequest;
use App\Models\Employee;
use App\Models\Payable;
use App\Models\PettyCash;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PettyCashController extends Controller
{
    use PayableTransactionTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('petty_cash.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function show(PettyCash $pettyCash)
    {
        return view('petty_cash.show', compact('pettyCash'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function destroy(PettyCash $pettyCash)
    {
        $pettyCash->delete();

        return redirect()->route('pettyCashes.index')->withStatus('Petty cash was deleted!');
    }

    public function submit(PettyCash $pettyCash)
    {
        $liquidation = $pettyCash->liquidations()->where('is_liquidated', false)->first();

        if ($pettyCash->is_submitted || !$liquidation) {
            return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('This is already submitted.');
        }

        DB::transaction(function () use ($pettyCash, $liquidation) {
            $payable = Payable::where('partner_id', $pettyCash->employee->id)->where('partner_type', Employee::class)->first();

            if (!$payable) {
                $payable = new Payable();
                $payable->partner_type = get_class($pettyCash->employee);
                $payable->partner_id = $pettyCash->employee->id;
                $payable->balance = 0;
                $payable->last_payment = 0;
                $payable->last_payment_at = null;
                $payable->save();
            }

            if ($liquidation) {
                $this->createPayableTransaction($liquidation, $payable->id, $liquidation->amount, 'add');

                $liquidation->is_liquidated = true;
				$liquidation->save();

                $pettyCash->is_submitted = true;
                $pettyCash->save();
            }
        });
        
        if ($pettyCash->is_submitted) {
            return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Petty cash was submitted!');
        } else {
            return redirect()->route('pettyCashes.show', $pettyCash->id)->withError('Petty cash was not submitted!');
        }
    }
}
