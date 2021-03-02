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
    public function index()
    {
        $suppliers = Supplier::whereHas('purchaseOrders')->get();

        return view('receipt_entry.index', compact('suppliers'));
    }

    public function supplierPurchaseOrder(Supplier $supplier)
    {
        $purchaseOrders = $supplier->purchaseOrders;

        return view('receipt_entry.supplier_purchase_order', compact('purchaseOrders'));
    }
}
