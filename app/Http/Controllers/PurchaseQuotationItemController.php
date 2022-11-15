<?php

namespace App\Http\Controllers;

use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use Illuminate\Http\Request;

class PurchaseQuotationItemController extends Controller
{
    public function create(Request $request, PurchaseQuotation $purchaseQuotation)
    {
        return view('purchase-quotation-items.create', compact('purchaseQuotation'));
    }

    public function edit(Request $request, PurchaseQuotation $purchaseQuotation, PurchaseQuotationItem $purchaseQuotationItem)
    {
        return view('purchase-quotation-items.edit', compact('purchaseQuotation', 'purchaseQuotationItem'));
    }
}
