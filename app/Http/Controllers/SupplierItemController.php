<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierItemRequest;
use App\Models\Item;
use App\Models\PurchaseRequestItem;
use App\Models\Supplier;
use App\Models\SupplierItem;
use Illuminate\Http\Request;

class SupplierItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Supplier $supplier)
    {
        $items = Item::all('id', 'name');

        return view('supplierItem.create', compact('items', 'supplier'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\SupplierItemRequest  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function store(SupplierItemRequest $request, Supplier $supplier)
    {
        $supplierItem = new SupplierItem($request->validated());
        if(!$request->validated()['discount_rate']) {
            $supplierItem->discount_rate = 0;
        }
        
        $supplierItem->supplier()->associate($supplier)->save();

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Supplier item was added to the supplier!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier, SupplierItem $supplierItem)
    {
        $items = Item::all('id', 'name');

        if($items->isEmpty()) return redirect()->route('items.index')->withStatus('Create a item first!');

        $suppliers = Supplier::all('id', 'name');

        return view('supplierItem.edit', compact('items', 'suppliers', 'supplier', 'supplierItem'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(SupplierItemRequest $request, Supplier $supplier, SupplierItem $supplierItem)
    {
        $supplierItem = $supplierItem->fill($request->validated());

        $item = Item::find($request->validated()['item']);

        $supplierItem->item()->associate($item)->supplier()->associate($supplier)->save();

        return redirect()->route('suppliers.show', compact('supplier'))->withStatus('Supplier item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier, SupplierItem $supplierItem)
    {
        $supplierItem->delete();

        return redirect()->route('suppliers.show', compact('supplier'));
    }

    /**
     * Get the supplier item filtered by item.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function filterSupplier(Request $request)
    {
        if(Item::where('id', $request->item)->doesntExist()) {
            $itemId = Item::select('id', 'name')->whereHas('supplierItems')->orderBy('name')->first()->id;
        } else {
            $itemId = $request->item;
        }

        $items = SupplierItem::where('item_id', $itemId)->with('supplier')->get()->sortBy('price');

        $data = [];

        foreach($items as $key => $item) {
            $data[$key]['price'] = $item->price;
            $data[$key]['supplier'] = $item->supplier;
        }

        $suppliers = collect($data);

        return view('purchase_request_items._suppliers', compact('suppliers'))->render();
    }

    public function discountRate(Request $request) {
        $purchaseRequestItem = PurchaseRequestItem::select('id', 'item_id', 'supplier_id', 'discount_rate')->where('id', $request->purchaseRequestItem)->first();

        if($purchaseRequestItem && ($purchaseRequestItem->item_id == $request->item) 
            && ($purchaseRequestItem->supplier_id == $request->supplier)) {
            return $purchaseRequestItem->discount_rate;
        } else {
            return SupplierItem::where('item_id', $request->item)->where('supplier_id', $request->supplier)->first()->discount_rate;
        }
    }
}
