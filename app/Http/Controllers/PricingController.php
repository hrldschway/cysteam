<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        return view('pricing.index');
    }

    public function create()
    {
        return view('pricing.create');
    }

    public function store(PricingRequest $request)
    {
        $pricing = new Pricing($request->validated());

        $pricing->save();

        return redirect()->route('pricings.index')->withStatus('Pricing was created.');
    }

    public function show(Pricing $pricing)
    {
        return view('pricing.show', compact('pricing'));
    }

    public function edit(Pricing $pricing)
    {  
        return view('pricing.edit', compact('pricing'));
    }

    public function update(PricingRequest $request, Pricing $pricing)
    {
        return redirect()->route('pricings.show', $pricing->id);
    }

    public function destroy(Pricing $pricing)
    {
        $pricing->delete();

        return redirect()->route('pricings.index')->withStatus('Pricing was deleted!');
    }
}
