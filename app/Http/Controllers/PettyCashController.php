<?php

namespace App\Http\Controllers;

use App\Http\Requests\PettyCashRequest;
use App\Models\Disbursement;
use App\Models\Employee;
use App\Models\PettyCash;
use Illuminate\Http\Request;

class PettyCashController extends Controller
{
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::all();

        $modeOfPayments = collect(['Cash', 'Check', 'Online']);

        return view('petty_cash.create', compact('employees', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PettyCashRequest $request)
    {
        $pettyCash = new PettyCash($request->validated());
        $pettyCash->save();

        return redirect()->route('pettyCashes.index')->withStatus('Petty cash was created!');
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function edit(PettyCash $pettyCash)
    {
        $employees = Employee::all();

        $modeOfPayments = collect(['Cash', 'Check', 'Online']);

        return view('petty_cash.edit', compact('pettyCash', 'employees', 'modeOfPayments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PettyCash  $pettyCash
     * @return \Illuminate\Http\Response
     */
    public function update(PettyCashRequest $request, PettyCash $pettyCash)
    {
        $pettyCash->fill($request->validated())->save();

        return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Petty cash was updated!');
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

    public function detachDisbursement(PettyCash $pettyCash, Disbursement $disbursement)
    {
        $pettyCash->disbursements()->detach($disbursement);

        if ($pettyCash->difference <= 0 || $pettyCash->is_finished == true) {
            $pettyCash->is_finished = false;
            $pettyCash->save();
        }

        return redirect()->route('pettyCashes.show', $pettyCash->id)->withStatus('Disbursement was detached!');
    }
}
