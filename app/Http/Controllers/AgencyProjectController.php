<?php

namespace App\Http\Controllers;

use App\Models\AgencyProject;
use App\Models\Agency;
use Illuminate\Http\Request;
use App\Enums\ProjectState;
use App\Enums\ModeOfPayment;
use App\Http\Requests\AgencyProjectRequest;

class AgencyProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agencyProjects = AgencyProject::with('agency')->get();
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
        $modeOfPayments = array_values(ModeOfPayment::asArray());
        $projectStates = array_values(ProjectState::asArray());

        return view('agency_project.create', compact('agencies', 'projectStates', 'modeOfPayments'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AgencyProjectRequest $request)
    {
        $agencyProjects = new AgencyProject($request->validated());
        $agency = Agency::find($request->validated()['agency_id']);
        $agencyProjects->agency()->associate($agency)->save();

        return redirect()->route('agency_projects.index')->withStatus('Agency Project was added!');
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
        $agencies = Agency::all('id', 'name');
        $modeOfPayments = array_values(ModeOfPayment::asArray());
        $projectStates = array_values(ProjectState::asArray());

        return view('agency_project.edit', compact('agencyProject', 'agencies', 'modeOfPayments', 'projectStates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function update(AgencyProjectRequest $request, AgencyProject $agencyProject)
    {
        $agencyProject->fill($request->validated());
        $agency = Agency::find($request->validated()['agency_id']);
        
        $agencyProject->agency()->associate($agency)->save();

        return redirect()->route('agency_projects.index')->withStatus('Agency Project was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AgencyProject  $agencyProject
     * @return \Illuminate\Http\Response
     */
    public function destroy(AgencyProject $agencyProject)
    {
        $agencyProject->delete();
        return redirect()->route('agency_projects.index')->withStatus('Agency Project was deleted!');
    }
}
