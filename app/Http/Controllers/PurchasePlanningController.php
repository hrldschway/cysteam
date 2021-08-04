<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchasePlanningRequest;
use App\Models\PurchasePlanning;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PurchasePlanningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('purchase_planning.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('purchase_planning.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchasePlanningRequest $request)
    {
        $purchasePlanning = new PurchasePlanning($request->validated());

        $purchasePlanning->from_at = Carbon::createFromFormat('m/d/Y', $request->from_at);
        $purchasePlanning->to_at = Carbon::createFromFormat('m/d/Y', $request->to_at);

        $purchasePlanning->save();
        
        return redirect()->route('purchasePlannings.show', compact('purchasePlanning'))->withStatus('Purchase Planning was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function show(PurchasePlanning $purchasePlanning)
    {
        return view('purchase_planning.show', compact('purchasePlanning'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchasePlanning $purchasePlanning)
    {
        return view('purchase_planning.edit', compact('purchasePlanning'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function update(PurchasePlanningRequest $request, PurchasePlanning $purchasePlanning)
    {
        $purchasePlanning->fill($request->validated());

        $purchasePlanning->from_at = Carbon::createFromFormat('m/d/Y', $request->from_at);
        $purchasePlanning->to_at = Carbon::createFromFormat('m/d/Y', $request->to_at);
    
        $purchasePlanning->save();
        return redirect()->route('purchasePlannings.show', compact('purchasePlanning'))->withStatus('The purchase planning was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchasePlanning  $purchasePlanning
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchasePlanning $purchasePlanning)
    {
        $purchasePlanning->delete();

        return redirect()->route('purchasePlannings.index')->withStatus('The purchase planning was deleted!');
    }
}
