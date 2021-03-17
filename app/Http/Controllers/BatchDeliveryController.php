<?php

namespace App\Http\Controllers;

use App\Models\BatchDelivery;
use Illuminate\Http\Request;

class BatchDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('batch_delivery.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('batch_delivery.create');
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
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return \Illuminate\Http\Response
     */
    public function show(BatchDelivery $batchDelivery)
    {
        return view('batch_delivery.show', compact('batchDelivery'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return \Illuminate\Http\Response
     */
    public function edit(BatchDelivery $batchDelivery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BatchDelivery $batchDelivery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return \Illuminate\Http\Response
     */
    public function destroy(BatchDelivery $batchDelivery)
    {
        //
    }
}
