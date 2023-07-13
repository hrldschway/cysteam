<?php

namespace App\Http\Controllers;

use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\Payable;
use App\Models\PayableVoucher;
use PDF;

class PayableVoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('payable_voucher.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('payable_voucher.create');
    }

    public function edit(PayableVoucher $payableVoucher)
    {
        return view('payable_voucher.edit', compact('payableVoucher'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\PayableVoucher  $payableVoucher
     * @return \Illuminate\Http\Response
     */
    public function show(PayableVoucher $payableVoucher)
    {
        return view('payable_voucher.show', compact('payableVoucher'));
    }

    public function printPayableVoucher(PayableVoucher $payableVoucher)
    {
        $receiptLogo = File::select('url')
            ->where('file_type', CompanyDetail::class)
            ->pluck('url')
            ->first();

        $pdf = PDF::loadView('pdf.payable-voucher', compact(
            'payableVoucher',
            'receiptLogo'
        ))
            ->setPaper('letter');

        return $pdf->stream('payable-voucher.pdf');
    }
}
