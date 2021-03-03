<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\LossesBrokerageRequest;
use App\Models\Item;
use App\Models\LossesBrokerage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LossesBrokerageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lossesBrokerages = LossesBrokerage::orderBy('date', 'desc')->searchLossesBrokerages($request->get('searchLossesBrokerage'))->paginate(15);

        $lossesBrokerages->appends(['searchLossesBrokerage' => $request->get('searchLossesBrokerage')]);

        return view('losses_brokerage.index', compact('lossesBrokerages'));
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
    public function store(LossesBrokerageRequest $request)
    {
        $lossesBrokerage = new LossesBrokerage($request->validated());

        $lossesBrokerage->date = Carbon::createFromFormat('m/d/Y', $request->date);

        $lossesBrokerage->user_id = auth()->user()->id;

        $lossesBrokerage->save();

        return redirect()->route('lossesBrokerages.index')->withStatus('Losses and Brokerage was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function show(LossesBrokerage $lossesBrokerage)
    {
        return view('losses_brokerage.show', compact('lossesBrokerage'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function edit(LossesBrokerage $lossesBrokerage)
    {
        $transactionTypes = TransactionType::getValues();
        
        $items = Item::all('id', 'name');

        return view('losses_brokerage.edit', compact('lossesBrokerage', 'transactionTypes', 'items'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function update(LossesBrokerageRequest $request, LossesBrokerage $lossesBrokerage)
    {
        $lossesBrokerage->fill($request->validated());

        $lossesBrokerage->date = Carbon::createFromFormat('m/d/Y', $request->date);

        $lossesBrokerage->user_id = auth()->user()->id;

        $lossesBrokerage->save();

        return redirect()->route('lossesBrokerages.index')->withStatus('Losses and Brokerage was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LossesBrokerage  $lossesBrokerage
     * @return \Illuminate\Http\Response
     */
    public function destroy(LossesBrokerage $lossesBrokerage)
    {
        $lossesBrokerage->delete();

        return redirect()->route('lossesBrokerages.index')->withStatus('Losses and Brokerage was deleted!');
    }
}
