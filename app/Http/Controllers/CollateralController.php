<?php

namespace App\Http\Controllers;

use App\Enums\Condition;
use App\Http\Requests\CollateralRequest;
use App\Models\Borrower;
use App\Models\Collateral;
use App\Models\CollateralType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CollateralController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('collateral.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $borrowers = Borrower::all();

        $conditions = Condition::getValues();

        $collateratTypes = CollateralType::select('id', 'name')->orderBy('name')->get();

        return view('collateral.create', compact('borrowers', 'conditions', 'collateratTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CollateralRequest $request)
    {
        $collateral = new Collateral($request->validated());
        $collateral->manufactured_date = $request->manufactured_date ? Carbon::createFromFormat('m/d/Y', $request->manufactured_date) : null;
        $collateral->save();

        return redirect()->route('collaterals.show', $collateral->id)->withStatus('Collateral was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Collateral  $collateral
     * @return \Illuminate\Http\Response
     */
    public function show(Collateral $collateral)
    {
        return view('collateral.show', compact('collateral'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Collateral  $collateral
     * @return \Illuminate\Http\Response
     */
    public function edit(Collateral $collateral)
    {
        $borrowers = Borrower::all();

        $conditions = Condition::getValues();

        $collateratTypes = CollateralType::select('id', 'name')->orderBy('name')->get();

        return view('collateral.edit', compact('borrowers', 'conditions', 'collateratTypes', 'collateral'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Collateral  $collateral
     * @return \Illuminate\Http\Response
     */
    public function update(CollateralRequest $request, Collateral $collateral)
    {
        $collateral->fill($request->validated());

        if ($request->manufactured_date) {
            $collateral->manufactured_date = Carbon::createFromFormat('m/d/Y', $request->manufactured_date);
        }

        $collateral->save();

        return redirect()->route('collaterals.index')->withStatus('Collateral was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Collateral  $collateral
     * @return \Illuminate\Http\Response
     */
    public function destroy(Collateral $collateral)
    {
        $collateral->delete();

        return redirect()->route('collaterals.index')->withStatus('Collateral was deleted!');
    }
}
