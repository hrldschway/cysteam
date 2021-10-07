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
        $companyDetailTypes = CompanyDetailType::getValues();

        return view('companyDetail.index', compact('companyDetailTypes'));
    }

    public function purchaseOrderDetails()
    {
        $purchaseOrderDetails = PurchaseOrderDetailType::getValues();

        return view('companyDetail.purchase_order_detail', compact('purchaseOrderDetails'));
    }

    public function receiptDetails()
    {
        $receiptDetails = ReceiptDetailType::getValues();
        
        return view('companyDetail.receipt_detail', compact('receiptDetails'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($type = null)
    {
        return view('companyDetail.create', compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CompanyDetailRequest $request, $type)
    {
        $type = ucwords(str_replace('-', ' ', $type));
        $requestName = Str::slug($type);

        $companyDetailType = CompanyDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $purchaseOrderDetailType = PurchaseOrderDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $receiptDetailType = ReceiptDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));

        $companyDetail = new CompanyDetail();

        if ($companyDetailType) {
            $companyDetail->type = $companyDetailType;

            $indexRoute = 'companyDetails.index';
            $status = 'Company ' . ucwords($type) . ' was created.';
        } elseif ($purchaseOrderDetailType) {
            $companyDetail->type = $purchaseOrderDetailType;

            $indexRoute = 'companyPurchaseOrderDetails.purchaseOrderDetails';
            $status = 'Purchase Order ' . ucwords($type) . ' was created.';
        } elseif ($receiptDetailType) {
            $companyDetail->type = $receiptDetailType;
            
            $indexRoute = 'companyReceiptDetails.receiptDetails';
            $status = 'Receipt ' . ucwords($type) . ' was created.';
        }

        $companyDetail->content = $request->{$requestName};

        if($type == CompanyDetailType::LOGO() && $request->hasFile($requestName)) {
            $image = 'data:image/' . $request->file($requestName)->clientExtension() . ';base64,'
                . base64_encode(file_get_contents($request->file($requestName)));
            $companyDetail->content = $image;
        }

        $companyDetail->save();

        return redirect()->route($indexRoute)->withStatus($status);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CompanyDetail  $companyDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(CompanyDetail $companyDetail, $type)
    {
        if(Str::slug($companyDetail->type) != $type) {
            return redirect()->route('companyDetails.index')->withError('Invalid company detail type.');
        }

        return view('companyDetail.edit', compact('companyDetail', 'type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CompanyDetailRequest $request, CompanyDetail $companyDetail, $type = null)
    {
        $type = ucwords(str_replace('-', ' ', $type));

        $requestName = Str::slug($type);

        $companyDetail->content = $request->{$requestName};
        
        if($type == CompanyDetailType::LOGO() && $request->hasFile($requestName)) {
            $image = 'data:image/' . $request->file($requestName)->clientExtension() . ';base64,'
            . base64_encode(file_get_contents($request->file($requestName)));
            $companyDetail->content = $image;
        }
        
        $companyDetail->save();
        
        $type = strtolower(str_replace('-', ' ', $type));

        $companyDetailType = CompanyDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $purchaseOrderDetailType = PurchaseOrderDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $receiptDetailType = ReceiptDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));

        if ($companyDetailType) {
            $indexRoute = 'companyDetails.index';
            $status = 'Company ' . ucwords($type) . ' was updated.';
        } elseif ($purchaseOrderDetailType) {
            $indexRoute = 'companyPurchaseOrderDetails.purchaseOrderDetails';
            $status = 'Purchase Order ' . ucwords($type) . ' was updated.';
        } elseif ($receiptDetailType) {
            $indexRoute = 'companyReceiptDetails.receiptDetails';
            $status = 'Receipt ' . ucwords($type) . ' was updated.';
        }

        return redirect()->route($indexRoute)->withStatus($status);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(CompanyDetail $companyDetail)
    {
        $type = $companyDetail->type;

        $companyDetail->delete();

        $companyDetailType = CompanyDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $purchaseOrderDetailType = PurchaseOrderDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));
        $receiptDetailType = ReceiptDetailType::coerce(Str::upper(str_replace(' ', '_', $type)));

        if ($companyDetailType) {
            $indexRoute = 'companyDetails.index';
            $status = 'Company ' . ucwords($type) . ' was deleted.';
        } elseif ($purchaseOrderDetailType) {
            $indexRoute = 'companyPurchaseOrderDetails.purchaseOrderDetails';
            $status = 'Purchase Order ' . ucwords($type) . ' was deleted.';
        } elseif ($receiptDetailType) {
            $indexRoute = 'companyReceiptDetails.receiptDetails';
            $status = 'Receipt ' . ucwords($type) . ' was deleted.';
        }

        return redirect()->route($indexRoute)->withStatus($status);
    }
}
