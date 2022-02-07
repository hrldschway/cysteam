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
    public function show(Supplier $supplier, SupplierItem $supplierItem)
    {
        $supplierItemDiscounts = $supplierItem->supplierItemDiscounts()->get()->paginate(15);
        
        $supplierItemHistories = $supplierItem->supplierItemHistories()->latest()->paginate();

        return view('supplierItem.show', compact('supplier', 'supplierItem', 'supplierItemDiscounts', 'supplierItemHistories'));
    }

	public function edit(Request $request, Supplier $supplier, SupplierItem $supplierItem)
    {
        $from = $request->from;
        $purchaseOrderId = $request->purchaseOrderId;
        
        return view('supplierItem.edit', compact('supplier', 'supplierItem', 'from', 'purchaseOrderId'));
    }

}
