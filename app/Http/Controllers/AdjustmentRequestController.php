<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Http\Requests\AdjustmentRequestRequest;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use Illuminate\Http\Request;

class AdjustmentRequestController extends Controller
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
    public function create(Adjustment $adjustment)
    {
        $documentTypes = DocumentType::getValues();

        return view('adjustment_request.create', compact('adjustment', 'documentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdjustmentRequestRequest $request, Adjustment $adjustment)
    {
        $adjustmentRequest = new AdjustmentRequest($request->validated());
        $adjustmentRequest->save();

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function show(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(AdjustmentRequest $adjustmentRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AdjustmentRequest $adjustmentRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(AdjustmentRequest $adjustmentRequest)
    {
        //
    }
}
