<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Http\Requests\PurchaseOrderItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PurchaseOrderItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(PurchaseOrder $purchaseOrder)
    {
        $medicines = Medicine::all('id', 'name');

        if(!$medicines->count()) {
            return redirect()->route('medicines.index')->withStatus('Create a medicine first!');
        }

        return view('purchaseOrderItem.create', compact('purchaseOrder', 'medicines'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder)
    {
        $purchaseOrderItem = new PurchaseOrderItem($request->validated());

        $medicine = Medicine::find($request->validated()['medicine']);

        $supplier = Supplier::find($request->validated()['supplier']);

        $purchaseOrderItem->medicine()->associate($medicine)->supplier()->associate($supplier)->purchaseOrder()->associate($purchaseOrder)->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $medicines = Medicine::all('id', 'name');

        if(!$medicines->count()) {
            return redirect()->route('medicines.index')->withStatus('Create a medicine first!');
        }

        return view('purchaseOrderItem.edit', compact('purchaseOrder', 'purchaseOrderItem', 'medicines'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PurchaseOrderItemRequest $request, PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem = $purchaseOrderItem->fill($request->validated());

        $medicine = Medicine::find($request->validated()['medicine']);

        $supplier = Supplier::find($request->validated()['supplier']);

        $purchaseOrderItem->medicine()->associate($medicine)->supplier()->associate($supplier)->purchaseOrder()->associate($purchaseOrder)->save();

        return redirect()->route('purchaseOrders.show', compact('purchaseOrder'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(PurchaseOrder $purchaseOrder, PurchaseOrderItem $purchaseOrderItem)
    {
        $purchaseOrderItem->delete();

        return redirect()->route('purchaseOrder.show', compact('purchaseOrder'));
    }
}
