<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierItemRequest;
use App\Models\History;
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
        return view('supplierItem.create', compact('supplier'));
    }

    public function show(Supplier $supplier, SupplierItem $supplierItem)
    {
        $supplierItemDiscounts = $supplierItem->supplierItemDiscounts()->get()->paginate(15);
        
        $supplierItemHistories = $supplierItem->supplierItemHistories()->latest()->paginate();

        // dd($supplierItemHistories);

        return view('supplierItem.show', compact('supplier', 'supplierItem', 'supplierItemDiscounts', 'supplierItemHistories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Supplier  $supplier
     * @param  \App\Models\SupplierItem  $supplierItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Supplier $supplier, SupplierItem $supplierItem)
    {
        $from = $request->from;
        $purchaseOrderId = $request->purchaseOrderId;
        
        return view('supplierItem.edit', compact('supplier', 'supplierItem', 'from', 'purchaseOrderId'));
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
