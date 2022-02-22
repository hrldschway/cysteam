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
