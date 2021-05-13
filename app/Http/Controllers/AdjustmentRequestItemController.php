<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\DocumentType;
use App\Enums\GeneralInventoryType;
use App\Http\Requests\AdjustmentRequestItemRequest;
use App\Models\Adjustment;
use App\Models\AdjustmentRequest;
use App\Models\AdjustmentRequestItem;
use App\Models\Cart;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\ComputeSaleTrait;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\Validator;

class AdjustmentRequestItemController extends Controller
{
    use ItemAdjustmentTrait, ComputeSaleTrait, GeneralInventorable;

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
        $adjustmentRequests = $adjustment->adjustmentRequests()->where('document_type', DocumentType::CREDIT)->get();

        $itemQuantity = 0;
        foreach ($adjustmentRequests as $adjustmentPlea) {
            $adjustmentRequestItems = $adjustmentPlea->adjustmentRequestItems()->where('item_id', $request->item_id)->get();
            foreach ($adjustmentRequestItems as $adjustmentRequestItem) {
                $itemQuantity += $adjustmentRequestItem->quantity;
            }
        }

        $cart = Cart::find($adjustment->transaction_id);
        $cartItem = $cart->cartItems()->where('item_id', $request->item_id)->first();

        $quantity = $cart->cartItems()->where('item_id', $request->item_id)->sum('quantity');
        $cartItemQuantity = abs($quantity - $itemQuantity);

        $adjustmentRequestItem = new AdjustmentRequestItem($request->validated());

        Validator::make($request->all(), [
            'quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . $cartItemQuantity],
        ])->validate();

        
        $adjustmentRequestItem->amount = round($request->price * $request->quantity, 2);
        $adjustmentRequestItem->save();

        $adjustmentRequest->amount = $adjustmentRequest->adjustmentRequestItems->sum('amount');
        $adjustmentRequest->update();

        if ($request->item_type == 'CartItem') {
            $adjustmentRequestItem->item_type = 'App\Models\CartItem';

            if ($request->is_returned == 1) {
                $inventory = Inventory::where('item_id', $request->item_id)->latest()->first();
                $newInventory = new Inventory($inventory->getOriginal());
                $newInventory->quantity = $request->quantity;
                $newInventory->save();

                $this->generateGeneralInventory($adjustmentRequestItem, GeneralInventoryType::DEBIT, $adjustmentRequestItem->quantity);
            }
        }
        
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
