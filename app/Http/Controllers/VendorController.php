<?php

namespace App\Http\Controllers;

use App\Enums\VatType;
use App\Http\Requests\VendorRequest;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $vendors = Vendor::searchVendors($request->get('search'))->paginate();
        
        $vendors->appends(['search' => $request->get('search')]);

        return view('partner.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vatTypes = VatType::getValues();

        return view('partner.create', compact('vatTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VendorRequest $request)
    {
        $vendor = new Vendor($request->validated());
        $vendor->save();
        
        return $request->from
            ? redirect($request->from . '?vendorId='. $vendor->id)->with(['status' => 'Vendor was added!'])
            : redirect()->route('vendors.index')->withStatus('Vendor was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function show(Vendor $vendor)
    {
        return view('partner.show', compact('vendor'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function edit(Vendor $vendor)
    {
        $vatTypes = VatType::getValues();

        return view('partner.edit', compact('vendor', 'vatTypes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function update(VendorRequest $request, Vendor $vendor)
    {
        $vendor->fill($request->validated())->save();

        return redirect()->route('vendors.show', $vendor)->withStatus('Vendor was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vendor $vendor)
    {
        $vendor->delete();

        return redirect()->route('vendors.index')->withStatus('Vendor was deleted!');   
    }
}
