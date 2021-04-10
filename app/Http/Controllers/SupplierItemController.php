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

        $supplierItem->save();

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
}
