<?php

namespace App\Http\Controllers;

use App\Models\FloatingInventory;
use Illuminate\Http\Request;

class FloatingInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('floating_inventory.index');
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
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Http\Response
     */
    public function show(FloatingInventory $floatingInventory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Http\Response
     */
    public function edit(FloatingInventory $floatingInventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FloatingInventory $floatingInventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FloatingInventory  $floatingInventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(FloatingInventory $floatingInventory)
    {
        //
    }
}
