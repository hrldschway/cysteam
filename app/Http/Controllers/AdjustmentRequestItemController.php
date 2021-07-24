<?php

namespace App\Http\Controllers;

use App\Enums\DocumentType;
use App\Http\Requests\AdjustmentRequestItemRequest;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Cart;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdjustmentRequestItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        return view('adjustment_request_item.create', compact('adjustment', 'adjustmentRequest'));
    }
    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Http\Response
     */
    public function show(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest, AdjustmentRequestItem $adjustmentRequestItem)
    {
        return view('adjustment_request_item.show', compact('adjustment', 'adjustmentRequest', 'adjustmentRequestItem'));
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest, AdjustmentRequestItem $adjustmentRequestItem)
    {
        $adjustmentRequestItem->delete();

        $adjustmentRequestItem->sizes()->detach();

        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id])->withStatus('Adjustment request item was deleted!');
    }
}
