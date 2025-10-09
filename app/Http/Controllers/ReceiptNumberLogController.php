<?php

namespace App\Http\Controllers;

use App\Models\ReceiptNumberLog;
use Illuminate\Http\Request;

class ReceiptNumberLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('receipt_number_log.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
     * @param  \App\Models\ReceiptNumberLog  $receiptNumberLog
     * @return \Illuminate\Http\Response
     */
    public function show(ReceiptNumberLog $receiptNumberLog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReceiptNumberLog  $receiptNumberLog
     * @return \Illuminate\Http\Response
     */
    public function edit(ReceiptNumberLog $receiptNumberLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReceiptNumberLog  $receiptNumberLog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ReceiptNumberLog $receiptNumberLog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReceiptNumberLog  $receiptNumberLog
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReceiptNumberLog $receiptNumberLog)
    {
        //
    }
}
