<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseRequestItemState;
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
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseRequest $purchaseRequest)
    {
        // Get all the medicines.
        $medicines = Medicine::all('id', 'name');

        // Get the value of PurchaseRequestState enum class.
        $purchaseRequestItemStates = array_values(PurchaseRequestItemState::asArray());

        return view('purchase_request_items.create', compact('purchaseRequest', 'medicines', 'purchaseRequestItemStates'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest)
    {
        $purchaseRequestItem = new PurchaseRequestItem($request->validated());

        $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();
        
        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was updated!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \app\Models\PurchaseRequest     $purchaseRequest
     * @param  \App\Models\PurchaseRequestItem $purchaseRequesItem
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        // Get all the id and name of medicines.
        $medicines = Medicine::all('id', 'name');

        // Get the value of PurchaseRequestItemState enum class.
        $purchaseRequestItemStates = array_values(PurchaseRequestItemState::asArray());

        return view('purchase_request_items.edit', compact('purchaseRequest', 'purchaseRequestItem', 'medicines', 'purchaseRequestItemStates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseRequestItemRequest $request, PurchaseRequest $purchaseRequest, PurchaseRequestItem $purchaseRequestItem)
    {
        // Fill the $purchaseRequestItem with the validated data.
        $purchaseRequestItem = $purchaseRequestItem->fill($request->validated());

        // Associate the related purchase request and save the purchase request item to the database.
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
        // Delete the purchase request item from the database.
        $purchaseRequestItem->delete();
        
        return redirect()->route('purchaseRequests.show', compact('purchaseRequest'))->withStatus('Purchase request item was removed!');
    }
}
