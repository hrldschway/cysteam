<?php

namespace App\Http\Controllers;

use App\Models\BadOrder;
use App\Models\BadOrderItem;
use Illuminate\Http\Request;

class BadOrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(BadOrder $badOrder)
    {
        return view('bad_order_item.create', compact('badOrder'));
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
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function show(BadOrderItem $badOrderItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function edit(BadOrderItem $badOrderItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BadOrderItem $badOrderItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BadOrderItem  $badOrderItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(BadOrderItem $badOrderItem)
    {
        //
    }
}
