<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgencyRequest;
use App\Models\Agency;
use App\Models\Municipality;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $agencies = Agency::searchAgencies($request->get('searchAgency'))->paginate(15);

        $agencies->appends(['searchAgency' => $request->get('searchAgency')]);

        return view('agency.index', compact('agencies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $municipalities = Municipality::all('id', 'name');

        return view('agency.create', compact('municipalities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AgencyRequest $request)
    {
        $agency = new Agency($request->validated());

        $agency->save();

        if($request->from) {
            return redirect($request->from)->with(['active' => $agency->id, 'status' => 'Agency was added!']);
        }

        return redirect()->route('agencies.index')->withStatus('Agency was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Agency $agency)
    {
        $projects = $agency->agencyProjects($request->get('searchAgencyProject'))->paginate(15);

        return view('agency.show', compact('agency', 'projects'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function edit(Agency $agency)
    {
        $municipalities = Municipality::all('id', 'name');
        
        return view('agency.edit', compact('agency', 'municipalities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function update(AgencyRequest $request, Agency $agency)
    {
        $agency->fill($request->validated())->save();

        return redirect()->route('agencies.show', compact('agency'))->withStatus('Agency was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Agency  $agency
     * @return \Illuminate\Http\Response
     */
    public function destroy(Agency $agency)
    {
        $agency->delete();

        return redirect()->route('agencies.index')->withStatus('Agency was deleted!');
    }
}
