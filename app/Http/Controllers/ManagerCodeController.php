<?php

namespace App\Http\Controllers;

use App\Models\ManagerCode;
use Illuminate\Http\Request;

class ManagerCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('manager_code.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ManagerCode  $managerCode
     * @return \Illuminate\Http\Response
     */
    public function show(ManagerCode $managerCode)
    {
        return view('manager_code.show', compact('managerCode'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ManagerCode  $managerCode
     * @return \Illuminate\Http\Response
     */
    public function edit(ManagerCode $managerCode)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ManagerCode  $managerCode
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ManagerCode $managerCode)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ManagerCode  $managerCode
     * @return \Illuminate\Http\Response
     */
    public function destroy(ManagerCode $managerCode)
    {
        //
    }
}
