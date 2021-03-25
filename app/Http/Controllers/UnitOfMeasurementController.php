<?php

namespace App\Http\Controllers;

use App\Models\UnitOfMeasurement;
use App\Enums\UnitOfMeasurement as UnitOfMeasurementEnum;
use Illuminate\Http\Request;

class UnitOfMeasurementController extends Controller
{
    public function index()
    {
        return view('unitOfMeasurement.index');
    }

    public function create()
    {
        $unitOfMeasurements = UnitOfMeasurementEnum::getValues();

        return view('unitOfMeasurement.create', $unitOfMeasurements);
    }

    public function store(UnitOfMeasurementRequest $request)
    {
        $unitOfMeasurement = new UnitOfMeasurement($request->validated());
        $unitOfMeasurement->save();

        return redirect()->route('unitOfMeasurements.show', $unitOfMeasurement->id)->withStatus('Unit of measurement was created.');
    }

    public function show(UnitOfMeasurement $unitOfMeasurement)
    {
        return view('unitOfMeasurement.show', compact('unitOfMeasurement'));
    }

    public function edit(UnitOfMeasurement $unitOfMeasurement)
    {
        $unitOfMeasurements = UnitOfMeasurementEnum::getValues();

        return view('unitOfMeasurement.edit', compact('unitOfMeasurement', 'unitOfMeasurements'));
    }

    public function update(UnitOfMeasurementRequest $request, UnitOfMeasurement $unitOfMeasurement)
    {
        $unitOfMeasurement->fill($request->validated());
        $unitOfMeasurement->save();

        return redirect()->route('unitOfMeasurements.show', compact('unitOfMeasurement'))
            ->withStatus('The unit of measurement was updated.');
    }

    public function destroy(UnitOfMeasurement $unitOfMeasurement)
    {
        $unitOfMeasurement->delete();

        return redirect()->route('unitOfMeasurements.index')->withStatus('The unit of measurement was deleted.');
    }
}
