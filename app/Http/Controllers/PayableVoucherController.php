<?php

namespace App\Http\Controllers;

use App\Models\PayableVoucher;
use Illuminate\Http\Request;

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
        return view('payable_voucher.form');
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
}
