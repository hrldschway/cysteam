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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdjustmentRequestItemRequest $request, Adjustment $adjustment, AdjustmentRequest $adjustmentRequest)
    {
        $item = Item::find($request->item_id);

        $cart = Cart::find($adjustment->transaction_id);
        $cartItem = $cart->cartItems()->where('item_id', $request->item_id)->first();

        $completedAdjustmentRequests = $adjustment->adjustmentRequests()->where('is_done', 1)
                                        ->whereHas('adjustmentRequestItems', function ($query) use ($item) {
                                            $query->where('item_id', $item->id)->where('adjustment_state', 'Adjustment Price');
                                        })->get();

        $latestItem = null;
        foreach ($completedAdjustmentRequests as $completedAdjustmentRequest) {
            $latestItem = $completedAdjustmentRequest->adjustmentRequestItems()->where('item_id', $item->id)->where('adjustment_state', 'Adjustment Price')->latest()->first();
        }
        
        if (!is_null($latestItem)) {
            $itemPrice = $latestItem->price;
        } else {
            $itemPrice = round(applyTax($cartItem->price), 2) - ($cartItem->discount / $cartItem->quantity);
        }
        
        if ($adjustmentRequest->document_type == DocumentType::CREDIT) {
            Validator::make($request->all(), [
                'price' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . round($itemPrice, 2)],
            ])->validate();
        } elseif ($adjustmentRequest->document_type == DocumentType::DEBIT) {
            Validator::make($request->all(), [
                'price' => ['bail', 'required', 'numeric', 'gte:' . round($itemPrice, 2)],
            ])->validate();
        }
        
        $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

        $itemQuantity = 0;
        foreach ($adjustmentRequests as $adjustmentPlea) {
            $adjustmentRequestItems = $adjustmentPlea->adjustmentRequestItems()->where('item_id', $request->item_id)->where('adjustment_state', 'Bad Order')->get();

            foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                $itemQuantity += $adjustmentRequestItem->quantity;
            }
        }

        $quantity = $cartItem->quantity;
        $cartItemQuantity = abs($quantity - $itemQuantity);

        $adjustmentRequestItem = new AdjustmentRequestItem($request->validated());

        Validator::make($request->all(), [
            'quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . $cartItemQuantity],
        ])->validate();

        if ($request->item_type == 'CartItem') {
            $adjustmentRequestItem->item_type = 'App\Models\CartItem';
        }
        
        if ($adjustmentRequestItem->adjustment_state == 'Adjustment Price') {
            $adjustmentRequestItem->amount = $request->price * $request->quantity;
            $adjustmentRequestItem->amount_difference = abs(($request->quantity * $itemPrice) - $adjustmentRequestItem->amount);
        } elseif ($adjustmentRequestItem->adjustment_state == 'Bad Order') {
            $adjustmentRequestItem->price = $itemPrice;
            $adjustmentRequestItem->amount = $adjustmentRequestItem->price * $request->quantity;
            $adjustmentRequestItem->amount_difference = $adjustmentRequestItem->amount;
        }
        
        $adjustmentRequestItem->save();

        $adjustmentRequest->amount = $adjustmentRequest->adjustmentRequestItems->sum('amount_difference');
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
