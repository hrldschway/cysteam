<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShelveRequest;
use App\Models\Shelve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShelveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $shelves = Shelve::where('name', 'LIKE', '%' . $request->get('searchShelve') . '%')->paginate(15);

        $shelves->appends(['searchShelve' => $request->get('searchShelve')]);

        return view('shelve.index', compact('shelves'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('shelve.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ShelveRequest $request)
    {
        $shelve = new Shelve($request->validated());
        $shelve->save();

        return redirect()->route('shelves.index')->withStatus('Supplier was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function show(Shelve $shelve)
    {
        return view('shelve.show', compact('shelve'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function edit(Shelve $shelve)
    {
        return view('shelve.edit', compact('shelve'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function update(ShelveRequest $request, Shelve $shelve)
    {
        $shelve->fill($request->validated())->save();

        return redirect()->route('shelves.index')->withStatus('Shelve was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shelve $shelve)
    {
        $shelve->delete();

        return redirect()->route('shelves.index')->withStatus('Shelve was deleted!');
    }
}
