<?php

namespace App\Http\Controllers;

use App\Enums\StockAdjustmentTransaction;
use App\Http\Requests\StockAdjustmentRequest;
use App\Models\Medicine;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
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
        $transactions = array_values(StockAdjustmentTransaction::asArray());

        $medicines = Medicine::all('id', 'name');

        return view('stock_adjustment.create', compact('transactions', 'medicines'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StockAdjustmentRequest $request)
    {
        $stockAdjustment = new StockAdjustment($request->validated());
        $a = $stockAdjustment->medicine;
        $b = $a->inventories;
        dd($b->quantity);

        // if($stockAdjustment->transaction == 'Return') {
            
        // }
        // if ($stockAdjustment->medicine()->inventories)
        // $stockAdjustment->save();

        return redirect()->route('stockAdjustments.index')->withStatus('Stock Adjustment was saved!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\StockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function show(StockAdjustment $stockAdjustment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\StockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function edit(StockAdjustment $stockAdjustment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StockAdjustment $stockAdjustment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\StockAdjustment  $stockAdjustment
     * @return \Illuminate\Http\Response
     */
    public function destroy(StockAdjustment $stockAdjustment)
    {
        //
    }
}
