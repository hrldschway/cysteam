<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\Waybill as EnumsWaybill;
use App\Models\Waybill;
use Illuminate\Http\Request;

class WaybillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $waybills = Waybill::all();
        return view('waybill.index', compact('waybills'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = array_values(EnumsWaybill::asArray());
        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return view('waybill.create', compact('locations', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function show(Waybill $waybill)
    {
        return view('waybill.store', compact('waybill'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function edit(Waybill $waybill)
    {
        $locations = array_values(EnumsWaybill::asArray());
        $modeOfPayments = array_values(ModeOfPayment::asArray());

        return view('waybill.edit', compact('waybill'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Waybill $waybill)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function destroy(Waybill $waybill)
    {
        //
    }
}
