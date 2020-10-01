<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicineRequest;
use App\Models\Medicine;
use App\Models\Label;
use App\Models\Inventory;
use App\Models\Supplier;
use App\Models\Manufacturer;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $medicines = Medicine::all();
        return view('medicine.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('medicine.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MedicineRequest $request)
    {
        $medicine = new Medicine($request->validated());

        if($request->get('is_prescribed') == null){
            $medicine->is_prescribed = 0;
        }
        else{
            $medicine->is_prescribed = 1;
        }

        $medicine->save();  

        return redirect()->route('medicines.index')->withStatus('Medicine was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function show(Medicine $medicine)
    {
        $labels = Label::all();
        $inventories = Inventory::all();
        $suppliers = Supplier::all();
        $manufacturers = Manufacturer::all();
        return view('medicine.show', compact('medicine', 'labels', 'inventories', 'suppliers', 'manufacturers'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function edit(Medicine $medicine)
    {
        return view('medicine.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function update(MedicineRequest $request, Medicine $medicine)
    {
        $medicine->fill($request->validated());

        if($request->get('is_prescribed') == null){
            $medicine->is_prescribed = 0;
        }
        else{
            $medicine->is_prescribed = 1;
        }

        $medicine->save();

        return redirect()->route('medicines.index')->withStatus('Medicine was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('medicines.index')->withStatus('Medicine was deleted');
    }

    public function attachLabel()
    {
        return view('medicine.attach_label');
    }

    public function addInventory()
    {
        return view('medicine.add_inventory');
    }

    public function addSupplier()
    {
        return view('medicine.add_supplier');
    }

    public function addManufacturer()
    {
        return view('medicine.add_Manufacturer');
    }
}
