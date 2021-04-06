<?php

namespace App\Http\Controllers;

use App\Http\Requests\MunicipalityRequest;
use App\Models\Barangay;
use App\Models\Municipality;
use Illuminate\Http\Request;

class MunicipalityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $municipalities = Municipality::searchMunicipalities($request->get('searchMunicipality'))->latest()->paginate(15);

        $municipalities->appends(['searchMunicipality' => $request->get('searchMunicipality')]);

        return view('municipality.index', compact('municipalities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('municipality.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MunicipalityRequest $request)
    {
        $from = $request->session()->get('from');

        $municipality = new Municipality($request->validated());

        $municipality->save();

        // return redirect()->route('municipalities.index')->withStatus('Municipality was added!');
        return $from
        ? redirect()->route($from)->with(['status' => 'Customer was created.', 'municipalityId' => $municipality->id])
        : redirect()->route('customers.create')->withStatus('Municipality was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Http\Response
     */
    public function show(Municipality $municipality)
    {
        $barangays = Barangay::where('municipality_id', $municipality->id)->get();
        
        return view('municipality.show', compact('municipality', 'barangays'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Http\Response
     */
    public function edit(Municipality $municipality)
    {
        return view('municipality.edit', compact('municipality'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Http\Response
     */
    public function update(MunicipalityRequest $request, Municipality $municipality)
    {
        $municipality->fill($request->validated())->save();

        return redirect()->route('municipalities.show', compact('municipality'))->withStatus('The municipality was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Http\Response
     */
    public function destroy(Municipality $municipality)
    {
        $municipality->delete();

        return redirect()->route('municipalities.index')->withStatus('The municipality was deleted.');
    }
}
