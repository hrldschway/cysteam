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
        $batchDeliveries = BatchDelivery::all();

        return $batchDeliveries->isEmpty() ? view('batch_delivery.empty') : view('batch_delivery.index');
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
        return view('batch_delivery.edit', compact('batchDelivery'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BatchDelivery  $batchDelivery
     * @return \Illuminate\Http\Response
     */
    public function destroy(BatchDelivery $batchDelivery)
    {
        $batchDelivery->delete();

        return redirect()->route('batchDeliveries.index')->withStatus('Batch Delivery was deleted!');
    }
}
