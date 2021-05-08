<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdjustmentRequestItemRequest;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Cart;
use Illuminate\Http\Request;

class AdjustmentRequestItemController extends Controller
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
    public function create(Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        if ($adjustment->transaction_type == 'App\Models\Cart') {
            $cart = Cart::find($adjustment->transaction_id);
            $items = $cart->cartItems;
        }

        return view('adjustment_request_item.create', compact('adjustment', 'adjustmentRequest', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdjustmentRequestItemRequest $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $adjustmentRequestItem = new AdjustmentRequestItem($request->validated());

        if ($request->item_type == 'CartItem') {
            $adjustmentRequestItem->item_type = 'App\Models\CartItem';
        }
        
        $adjustmentRequestItem->amount = round($request->price * $request->quantity, 2);
        $adjustmentRequestItem->save();

        $adjustmentRequest->amount = $adjustmentRequest->adjustmentRequestItems->sum('amount');
        $adjustmentRequest->update();
        
        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id])->withStatus('Adjustment request item was added!');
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Http\Response
     */
    public function edit(AdjustmentRequestItem $adjustmentRequestItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AdjustmentRequestItem  $adjustmentRequestItem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AdjustmentRequestItem $adjustmentRequestItem)
    {
        //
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

        return redirect()->route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id])->withStatus('Adjustment request item was deleted!');
    }
}
