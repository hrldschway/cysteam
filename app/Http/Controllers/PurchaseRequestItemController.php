<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\SupplierItem;
use App\Http\Requests\PurchaseRequestItemRequest;

class PurchaseRequestItemController extends Controller
{

    /**
     * Show the form for creating a new resource.
     *
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseRequest $purchaseRequest)
    {
        $items = Item::select('id', 'name')->whereHas('supplierItems')->orderBy('name')->get();

        return view('purchase_request_items.create', compact('purchaseRequest', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\PurchaseRequestItemRequest  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest)
    {
        $itemPrice = SupplierItem::select('price')->whereItemId($request->item_id)->whereSupplierId($request->supplier_id)->first();
        
        $purchaseRequestItem = new PurchaseRequestItem($request->validated());

        $purchaseRequestItem->price = $request->discounted_price * $request->quantity;

        $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was updated!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \app\Models\PurchaseRequest  $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequesItem
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $items = Item::select('id', 'name')->orderBy('name')->get();

        return view('purchase_request_items.edit', compact('purchaseRequest', 'purchaseRequestItem', 'items'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\PurchaseRequestItemRequest  $request
     * @param  \App\Models\PurchaseRequest  $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem  $purchaseRequestItem
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $itemPrice = SupplierItem::select('price')->whereItemId($request->item_id)->whereSupplierId($request->supplier_id)->first();

        $purchaseRequestItem = $purchaseRequestItem->fill($request->validated());

        $purchaseRequestItem->price = $request->discounted_price * $request->quantity;

        $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\PurchaseRequest $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem $purchaseRequestItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        $purchaseRequestItem->delete();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was removed!');
    }
}
