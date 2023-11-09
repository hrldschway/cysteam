<?php

namespace App\Http\Controllers;

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Http\Requests\CompanyDetailRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('companyDetail.index');
    }

    public function purchaseOrderDetails()
    {
        return view('companyDetail.purchase_order_detail');
    }

    public function receiptDetails()
    {
        return view('companyDetail.receipt_detail');
    }
}
