<?php

namespace App\Http\Controllers;

use App\Http\Requests\MunicipalityRequest;
use App\Models\Municipality;
use App\Models\AgencyProject;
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
        $municipalities = Municipality::where('name', 'LIKE', '%' . $request->get('searchMunicipality') . '%')->paginate(15);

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
        $municipality = new Municipality($request->validated());

        $municipality->save();

        return redirect()->route('municipalities.index')->withStatus('Municipality was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Municipality  $municipality
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Municipality $municipality)
    {
        $searchAgency = $request->get('searchAgency');

        $agencies = $municipality->agencies()
            ->where(function($query) use($searchAgency) {
                $query->where('name', 'LIKE', '%' . $searchAgency . '%')
                      ->orWhere('address', 'LIKE', '%' . $searchAgency . '%');
            })->paginate(15);

        $agencies->appends(['searchAgency' => $searchAgency]);

        return view('municipality.show', compact('municipality', 'agencies'));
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

        return redirect()->route('municipalities.show', compact('municipality'))->withStatus("Municipality was updated!");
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

        return redirect()->route('municipalities.index')->withStatus('Municipality was deleted!');
    }

    public function addProject()
    {
        return view('municipality.add_project');
    }
}
