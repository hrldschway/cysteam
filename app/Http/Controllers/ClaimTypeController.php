<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClaimTypeRequest;
use App\Models\ClaimType;
use Illuminate\Http\Request;

class ClaimTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $claimTypes = ClaimType::searchClaimTypes($request->get('search'))->paginate();

        $claimTypes->appends(['search' => $request->get('search')]);

        return view('claim_type.index', compact('claimTypes')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('claim_type.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ClaimTypeRequest $request)
    {
        $claimType = new ClaimType($request->validated());

        $claimType->save();

        return redirect()->route('claimTypes.index')->withStatus('Claim Type was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ClaimType  $claimType
     * @return \Illuminate\Http\Response
     */
    public function show(ClaimType $claimType)
    {
        return view('claim_type.show', compact('claimType'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ClaimType  $claimType
     * @return \Illuminate\Http\Response
     */
    public function edit(ClaimType $claimType)
    {
        return view('claim_type.edit', compact('claimType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ClaimType  $claimType
     * @return \Illuminate\Http\Response
     */
    public function update(ClaimTypeRequest $request, ClaimType $claimType)
    {
        $claimType->fill($request->validated())->save();

        return redirect()->route('claimTypes.show', compact('claimType'))->withStatus('The claim type was updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ClaimType  $claimType
     * @return \Illuminate\Http\Response
     */
    public function destroy(ClaimType $claimType)
    {
        $claimType->delete();

        return redirect()->route('claimTypes.index')->withStatus('The claim type was deleted!');
    }
}
