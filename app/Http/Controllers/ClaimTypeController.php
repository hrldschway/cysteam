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
        return view('claim_type.index');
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
