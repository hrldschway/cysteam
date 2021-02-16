<?php

namespace App\Http\Controllers;

use App\Enums\ModeOfPayment;
use App\Enums\Waybill as EnumsWaybill;
use App\Http\Requests\WaybillRequest;
use App\Models\Waybill;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WaybillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $waybills = Waybill::searchWaybills($request->get('searchWaybill'))->paginate(15);

        $waybills->appends(['searchWaybill' => $request->get('searchWaybill')]);

        return view('waybill.index', compact('waybills'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = EnumsWaybill::getValues();

        $modeOfPayments = ModeOfPayment::getValues();

        return view('waybill.create', compact('locations', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(WaybillRequest $request)
    {
        $waybill = new Waybill($request->validated());

        $waybill->shipped_date = Carbon::createFromFormat('m/d/Y', $request->shipped_date);

        $waybill->received_date = Carbon::createFromFormat('m/d/Y', $request->received_date);

        $waybill->save();

        return redirect()->route('waybills.index')->withStatus('Waybill was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Waybill $waybill)
    {
        $packages = $waybill->packages($request->get('searchPackage'))->paginate(15);

        $packages->appends(['searchPackage' => $request->get('searchPackage')]);

        return view('waybill.show', compact('waybill', 'packages'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function edit(Waybill $waybill)
    {
        $locations = EnumsWaybill::getValues();

        $modeOfPayments = ModeOfPayment::getValues();

        return view('waybill.edit', compact('waybill', 'locations', 'modeOfPayments'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\WaybillRequest  $request
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function update(WaybillRequest $request, Waybill $waybill)
    {
        $waybill->fill($request->validated());
        
        $waybill->shipped_date = Carbon::createFromFormat('m/d/Y', $request->shipped_date);

        $waybill->received_date = Carbon::createFromFormat('m/d/Y', $request->received_date);
        
        $waybill->save();

        return redirect()->route('waybills.show', compact('waybill'))->withStatus('Waybill was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Waybill  $waybill
     * @return \Illuminate\Http\Response
     */
    public function destroy(Waybill $waybill)
    {
        $waybill->delete();

        return redirect()->route('waybills.index')->withStatus('Waybill was deleted!');
    }
}
