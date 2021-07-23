<?php

namespace App\Http\Controllers;

use App\Enums\JobDescription;
use App\Http\Requests\AgentRequest;
use App\Models\Agent;
use App\Models\Employee;
use App\Models\Trucking;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Trucking $trucking)
    {
        // $users = User::whereHas('roles', function($query) {
        //     $query->where('name', '!=', 'Super Admin');
        // })->orWhereDoesntHave('roles')->get();

        $employees = Employee::all();

        $jobDescriptions = JobDescription::getValues();

        return view('agent.create', compact('employees', 'trucking', 'jobDescriptions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AgentRequest $request, Trucking $trucking)
    {
        $agent = new Agent($request->validated());
        $agent->user_id = auth()->user()->id;
        $agent->save();
    
        return redirect()->route('truckings.show', $trucking->id)->withStatus('Agent was added!');
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Agent  $agent
     * @return \Illuminate\Http\Response
     */
    public function destroy(Trucking $trucking, User $agent)
    {
        $agent = Agent::where('trucking_id', $trucking->id)->where('user_id', $agent->id);
        $agent->delete();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Agent was detached!');
    }
}
