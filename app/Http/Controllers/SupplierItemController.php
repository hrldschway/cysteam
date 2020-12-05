<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierItemRequest;
use App\Models\Medicine;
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
        $medicines = Medicine::all('id', 'name');

        return view('supplierItem.create', compact('medicines', 'supplier'));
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

        $medicine = Medicine::find($request->validated()['medicine']);

        $supplierItem->medicine()->associate($medicine)->supplier()->associate($supplier)->save();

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
        $medicines = Medicine::all('id', 'name');

        if($medicines->isEmpty()) return redirect()->route('medicines.index')->withStatus('Create a medicine first!');

        $suppliers = Supplier::all('id', 'name');

        return view('supplierItem.edit', compact('medicines', 'suppliers', 'supplier', 'supplierItem'));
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

        $medicine = Medicine::find($request->validated()['medicine']);

        $supplierItem->medicine()->associate($medicine)->supplier()->associate($supplier)->save();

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
     * Get the supplier item filtered by medicine.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function filterSupplier(Request $request)
    {
        $items = SupplierItem::where('medicine_id', $request->get('medicine'))->with('supplier')->get()->sortBy('price');

        $data = [];

        foreach($items as $key => $item) {
            $data[$key]['price'] = $item->price;
            $data[$key]['supplier'] = $item->supplier;
        }

        $suppliers = collect($data);

        return view('purchase_request_items._suppliers', compact('suppliers'))->render();
    }
}
