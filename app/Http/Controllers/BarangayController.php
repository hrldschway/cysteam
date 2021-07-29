<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayRequest;
use App\Models\Barangay;
use App\Models\Municipality;
use Illuminate\Http\Request;

class BarangayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $barangays = Barangay::searchBarangays($request->get('searchBarangay'))->latest()->paginate(15);

        $barangays->appends(['searchBarangay' => $request->get('searchBarangay')]);

        return view('barangay.index', compact('barangays'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $municipalities = Municipality::all('id', 'name');

        return view('barangay.create', compact('municipalities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BarangayRequest $request)
    {
        $barangay = new Barangay($request->validated());

        $barangay->save();

        return redirect()->route('barangays.index')->withStatus('Barangay was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function show(Barangay $barangay)
    {
        $municipality = Municipality::all('id', 'name');

        return view('barangay.show', compact('barangay', 'municipality'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function edit(Barangay $barangay)
    {
        $municipalities = Municipality::all('id', 'name');

        return view('barangay.edit', compact('barangay', 'municipalities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function update(BarangayRequest $request, Barangay $barangay, Municipality $municipality)
    {
        $barangay->fill($request->validated())->save();

        return redirect()->route('barangays.show', compact('barangay', 'municipality'))->withStatus('The barangay was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function destroy(Barangay $barangay)
    {
        $barangay->delete();

        return redirect()->route('barangays.index')->withStatus('The barangay was deleted!');
    }
}
