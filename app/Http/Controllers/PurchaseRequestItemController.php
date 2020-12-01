<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Http\Requests\PurchaseRequestItemRequest;
use Illuminate\Http\Request;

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
        $this->authorize('update', $purchaseRequest);

        $medicines = Medicine::all('id', 'name');

        return view('purchase_request_items.create', compact('purchaseRequest', 'medicines'));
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
        $this->authorize('update', $purchaseRequest);

        $purchaseRequestItem = new PurchaseRequestItem($request->validated());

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
        $this->authorize('update', $purchaseRequest);

        $medicines = Medicine::all('id', 'name');

        return view('purchase_request_items.edit', compact('purchaseRequest', 'purchaseRequestItem', 'medicines'));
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
        $this->authorize('update', $purchaseRequest);

        $purchaseRequestItem = $purchaseRequestItem->fill($request->validated());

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
        $this->authorize('update', $purchaseRequest);

        $purchaseRequestItem->delete();

        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was removed!');
    }
}
