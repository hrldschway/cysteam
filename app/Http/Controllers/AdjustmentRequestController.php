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

        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id])->withStatus('Adjustment request was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequestItems = $adjustmentRequest->adjustmentRequestItems()
                                    ->orderByDesc('created_at')->paginate();

        $adjustmentRequestItems->appends(['search' => $request->get('search')]);

        return view('adjustment_request.show', compact('adjustment', 'adjustmentRequest', 'adjustmentRequestItems'));
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdjustmentRequest  $adjustmentRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequest->delete();

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request was deleted!');
    }

    public function finalizeAdjustmentRequest(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequest->is_done = 1;
        $adjustmentRequest->save();

        return redirect()->route('adjustments.show', $adjustment->id)->withStatus('Adjustment request was finalized!');
    }
}
