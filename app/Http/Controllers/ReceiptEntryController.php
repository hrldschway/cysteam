<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class ReceiptEntryController extends Controller
{
    /**
     * Display a listing of the suppliers with purchase order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $suppliers = Supplier::whereHas('purchaseOrders')->suppliers($request->get('searchSupplier'))->paginate(15);

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        return view('receipt_entry.index', compact('suppliers'));
    }

    public function supplierPurchaseOrder(Request $request, Supplier $supplier)
    {
        $purchaseOrders = $supplier->purchaseOrders()->searchPurchaseOrders($request->get('searchPurchaseOrder'))->paginate(15);

        $purchaseOrders->appends(['searchPurchaseOrder' => $request->get('searchPurchaseOrder')]);

        return view('receipt_entry.supplier_purchase_order', compact('purchaseOrders'));
    }
}
