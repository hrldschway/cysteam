<?php

namespace App\Http\Controllers;

use App\Http\Requests\TruckingRequest;
use App\Models\Agent;
use App\Models\Trucking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TruckingController extends Controller
{
    /**
     * Display a listing of the truckings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $truckings = Trucking::searchTruckings($request->get('searchTrucking'))->paginate(15);

        $truckings->appends(['searchTrucking' => $request->get('searchTrucking')]);

        return view('trucking.index', compact('truckings'));
    }

    public function create()
    {
        return view('trucking.create');
    }

    public function store(TruckingRequest $request)
    {
        $trucking = new Trucking($request->validated());
        $trucking->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $trucking->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $trucking->save();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking was added!');
    }

    public function edit(Trucking $trucking)
    {
        return view('trucking.edit', compact('trucking'));
    }

    public function update(TruckingRequest $request, Trucking $trucking)
    {
        $trucking->fill($request->validated());
        $trucking->start_at = Carbon::createFromFormat('m/d/Y', $request->start_at);
        $trucking->end_at = Carbon::createFromFormat('m/d/Y', $request->end_at);
        $trucking->save();

        return redirect()->route('truckings.show', $trucking->id)->withStatus('Trucking was updated!');
    }

    /**
     * Display the specified trucking.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Trucking $trucking)
    {
        $agents = $trucking->users()->paginate(15, ['*'], 'agents_page');

        $truckingItems = $trucking->truckingItems()->paginate(15, ['*'], 'trucking_items_page');

        return view('trucking.show', compact('trucking', 'agents', 'truckingItems'));
    }

    public function destroy(Trucking $trucking)
    {
        $trucking->delete();

        return redirect()->route('truckings.index')->withStatus('Trucking was deleted!');
    }

    public function endingInventory(Trucking $trucking)
    {
        return view('trucking.ending_inventory', compact('trucking'));
    }
}
