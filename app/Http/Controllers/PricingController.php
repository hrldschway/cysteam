<?php

namespace App\Http\Controllers;

use App\Exports\PricingExport;
use App\Models\Pricing;
use App\Http\Requests\PricingRequest;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $pricings = Pricing::all();

        return view('pricing.index'); 
    }

    // public function create()
    // {
    //     return view('pricing.create');
    // }

    // public function store(PricingRequest $request)
    // {
    //     $pricing = new Pricing($request->validated());

    //     $pricing->save();

    //     return redirect()->route('pricings.index')->withStatus('Pricing was created.');
    // }

    public function show(Pricing $pricing)
    {
        return view('pricing.show', compact('pricing'));
    }

    // public function edit(Pricing $pricing)
    // {  
    //     return view('pricing.edit', compact('pricing'));
    // }

    // public function update(PricingRequest $request, Pricing $pricing)
    // {
    //     $pricing->fill($request->validated());

    //     $pricing->save();

    //     return redirect()->route('pricings.show', $pricing->id)->withStatus('Pricing was updated.');
    // }

    public function destroy(Pricing $pricing)
    {
        $pricing->delete();

        return redirect()->route('pricings.index')->withStatus('Pricing was deleted!');
    }

    public function export(Pricing $pricing)
    {
        return new PricingExport($pricing);
    }
}
