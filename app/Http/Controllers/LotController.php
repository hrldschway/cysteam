<?php

namespace App\Http\Controllers;

use App\Http\Requests\LotRequest;
use App\Models\Lot;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

class LotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $lots = Lot::searchLots($request->get('searchLot'))->orderBy('expiration_date')->paginate(15);

        $lots->appends(['searchLot' => $request->get('searchLot')]);
        
        return $lots->isEmpty() ? view('lot.empty') : view('lot.index', compact('lots')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $request->session()->keep(['from', 'parentModelId']);

        return view('lot.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LotRequest $request)
    {
        $from = $request->session()->get('from');

        $parentModelId = $request->session()->get('parentModelId');

        $lot = new Lot($request->validated());

        $lot->save();

        return $from
            ? redirect()->route($from, $parentModelId)->withStatus('Lot was added!')->withActive($lot->id)
            : redirect()->route('lots.index')->withStatus('Lot was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lot  $lot
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Lot $lot)
    {
        $inventories = $lot->inventories($request->get('searchInventory'))->paginate(15);

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        return view('lot.show', compact('lot', 'inventories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lot  $lot
     * @return \Illuminate\Http\Response
     */
    public function edit(Lot $lot)
    {
        return view('lot.edit', compact('lot'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\LotRequest  $request
     * @param  \App\Models\Lot  $lot
     * @return \Illuminate\Http\Response
     */
    public function update(LotRequest $request, Lot $lot)
    {
        $lot->fill($request->validated())->save();

        return redirect()->route('lots.show', compact('lot'))->withStatus('Lot was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Lot  $lot
     * @return \Illuminate\Http\Response
     */
    public function destroy(Lot $lot)
    {
        $lot->delete();

        return redirect()->route('lots.index')->withStatus('Lot was deleted!');
    }

    /**
     * Display a listing lots that will be expired in 30 days.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function expiration(Request $request)
    {
        $lots = Lot::searchLots($request->get('searchLot'))
            ->where('expiration_date', '>=', Carbon::now())
            ->whereHas('inventories')
            ->orderBy('expiration_date')
            ->paginate(15);

        $lots->appends(['searchLot' => $request->get('searchLot')]);

        return view('lot.expiration', compact('lots'));
    }
}
