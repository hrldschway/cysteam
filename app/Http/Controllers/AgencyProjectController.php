<?php

namespace App\Http\Controllers;

use App\Models\AgencyProject;
use App\Models\Agency;
use Illuminate\Http\Request;
use App\Enums\ProjectState;
use App\Enums\ModeOfPayment;

class AgencyProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agencyProjects = AgencyProject::all('id', 'name');
        return view('agency_project.index', compact('agencyProjects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $agencies = Agency::all('id', 'name');
        $projectStates = array_values(ProjectState::asArray());
        $modeOfPayments = array_values(ModeOfPayment::asArray());
        return view('agency_project.create', compact('agencies', 'projectStates', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $agencyProjects = new AgencyProject($request->validated());
        $agencyProjects->save();

        return redirect()->route('agency_project.index')->withStatus('Agency Project was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function show(AgencyProject $agencyProject)
    {
        return view('agency_project.show', compact('agencyProject'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function edit(AgencyProject $agencyProject)
    {
        return view('agency_project.edit', compact('agencyProject'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AgencyProject $agencyProject)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(AgencyProject $agencyProject)
    {
        //
    }
}
