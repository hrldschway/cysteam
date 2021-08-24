<?php

namespace App\Http\Controllers;

use App\Http\Requests\BadOrderRequest;
use App\Models\BadOrder;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BadOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('bad_order.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all();

        return view('bad_order.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BadOrderRequest $request)
    {
        $badOrder = new BadOrder($request->validated());
        $badOrder->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function show(BadOrder $badOrder)
    {
        return view('bad_order.show', compact('badOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function edit(BadOrder $badOrder)
    {
        $customers = Customer::all();

        return view('bad_order.edit', compact('badOrder', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function update(BadOrderRequest $request, BadOrder $badOrder)
    {
        $badOrder->fill($request->validated());
        $badOrder->date = Carbon::createFromFormat('m/d/Y', $request->date);
        $badOrder->save();

        return redirect()->route('badOrders.show', $badOrder->id)->withStatus('Bad Order was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BadOrder  $badOrder
     * @return \Illuminate\Http\Response
     */
    public function destroy(BadOrder $badOrder)
    {
        $badOrder->delete();

        return redirect()->route('badOrders.index')->withStatus('Bad Order was deleted!');
    }
}
