<?php

namespace App\Http\Controllers;

class ClaimTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('claim_type.index');
    }
}
