<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Item;
use App\Models\LossesBrokerage;
use Illuminate\Http\Request;

class LossesBrokerageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $transactionTypes = TransactionType::getValues();
        $items = Item::all('id', 'name');

        return view('losses_brokerage.create', compact('transactionTypes', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function show(LossesBrokerage $lossesBrokerage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function edit(LossesBrokerage $lossesBrokerage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LossesBrokerage $lossesBrokerage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function destroy(LossesBrokerage $lossesBrokerage)
    {
        //
    }
}
