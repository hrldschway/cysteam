<?php

namespace App\Http\Controllers;

use App\Http\Requests\PettyCashDisbursementRequest;
use App\Models\AccountTitle;
use App\Models\Liquidation;
use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PettyCashDisbursementController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(PettyCash $pettyCash)
    {
        $suppliers = Supplier::all();
        $accountTitles = AccountTitle::all();

        return view('petty_cash_disbursement.create', compact('pettyCash', 'suppliers', 'accountTitles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PettyCashDisbursementRequest $request, PettyCash $pettyCash)
    {
        $this->validateDisbursement($request, $pettyCash);

        $pettyCashDisbursement = new PettyCashDisbursement($request->validated());
        $pettyCashDisbursement->save();

        $amount = $pettyCash->pettyCashDisbursements()->whereDoesntHave('liquidation')->sum('amount');

        $liquidation = Liquidation::where('petty_cash_id', $pettyCash->id)->where('is_liquidated', false)->first();
        
        if (!$liquidation) {
            $liquidation = new Liquidation();
            $liquidation->petty_cash_id = $pettyCash->id;
            $liquidation->series_id = date($pettyCash->id . 'YmdHi');
        }

        $liquidation->amount = $liquidation->amount + $amount;
        $liquidation->save();

        $pettyCashDisbursement->liquidation_id = $liquidation->id;
        $pettyCashDisbursement->save();

        $pettyCash->is_submitted = false;
        $pettyCash->save();

        return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Petty cash disbursement was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Http\Response
     */
    public function show(PettyCash $pettyCash, PettyCashDisbursement $pettyCashDisbursement)
    {
        return view('petty_cash_disbursement.show', compact('pettyCash', 'pettyCashDisbursement'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Http\Response
     */
    public function edit(PettyCash $pettyCash, PettyCashDisbursement $pettyCashDisbursement)
    {
        $suppliers = Supplier::all();
        $accountTitles = AccountTitle::all();

        return view('petty_cash_disbursement.edit', compact('pettyCash', 'pettyCashDisbursement', 'suppliers', 'accountTitles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Http\Response
     */
    public function update(PettyCashDisbursementRequest $request, PettyCash $pettyCash, PettyCashDisbursement $pettyCashDisbursement)
    {
        $this->validateDisbursement($request, $pettyCash, $pettyCashDisbursement);

        $pettyCashDisbursement->fill($request->validated())->save();
        
        return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Petty cash disbursement was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PettyCashDisbursement  $pettyCashDisbursement
     * @return \Illuminate\Http\Response
     */
    public function destroy(PettyCash $pettyCash, PettyCashDisbursement $pettyCashDisbursement)
    {
        $pettyCashDisbursement->delete();

        return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Petty cash disbursement was deleted!');
    }

    public function validateDisbursement($request, $pettyCash, $pettyCashDisbursement = null)
    {
        if($pettyCashDisbursement) {
            $remainingAmount = $pettyCash->remaining_amount + $pettyCashDisbursement->amount;
        }

        Validator::make($request->all(), [
            'amount' => ['required', 'numeric', 
                        $request->_method == 'PUT' 
                            ? 'lte:' . $remainingAmount
                            : 'lte:' . $pettyCash->remaining_amount]
        ])->validate();
    }
}
