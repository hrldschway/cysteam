<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Enums\CostingMethod;
use App\Exports\MedicinesExport;
use App\Imports\MedicinesImport;
use App\Http\Requests\MedicineRequest;
use App\Models\Brand;
use App\Models\Medicine;
use App\Models\Label;
use App\Models\Supplier;
use App\Models\Manufacturer;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicineController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the medicines.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $medicines = Medicine::searchMedicines($request->get('searchMedicine'))->orderBy('name')->paginate(15);

        $medicines->appends(['searchMedicine' => $request->get('searchMedicine')]);

        return view('medicine.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new medicine.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $brands = Brand::select('id', 'name')->orderBy('name')->get();

        $categories = Category::getValues();

        $costingMethods = CostingMethod::getValues();
        
        return view('medicine.create', compact('categories', 'costingMethods', 'brands'));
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

        $medicine->reorder_point = $request->reorder_point ?? 0;

        $medicine->save();

        if($request->from) return redirect($request->from)->with(['active' => $medicine->id, 'status' => 'Medicine was added!']);

        return redirect()->route('medicines.index')->withStatus('Medicine was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Medicine $medicine)
    {
        $inventories = $medicine->inventories($request->get('searchInventory'))->paginate(15, ['*'], 'inventories_page');

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        $labels = $medicine->labels($request->get('searchLabel'))->paginate(15, ['*'], 'labels_page');

        $labels->appends(['searchLabel' => $request->get('searchLabel')]);

        $suppliers = $medicine->suppliers($request->get('searchSupplier'))->paginate(15, ['*'], 'suppliers_page');

        $suppliers->appends(['searchSupplier' => $request->get('searchSupplier')]);

        $manufacturers = $medicine->manufacturers($request->get('searchManufacturer'))->paginate(15, ['*'], 'manufacturers_page');

        $manufacturers->appends(['searchManufacturer' => $request->get('searchManufacturer')]);

        return view('medicine.show', compact('medicine', 'inventories', 'labels', 'suppliers', 'manufacturers'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function edit(Medicine $medicine)
    {
        $brands = Brand::select('id', 'name')->orderBy('name')->get();

        $categories = Category::getValues();

        $costingMethods = CostingMethod::getValues();

        return view('medicine.edit', compact('medicine', 'costingMethods', 'brands', 'categories'));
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

        $medicine->reorder_point = $request->reorder_point ?? 0;

        $medicine->save();

        return redirect()->route('medicines.show', compact('medicine'))->withStatus('Medicine was updated!');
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

    /**
     * Show the form for attaching label.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachLabelForm(Medicine $medicine)
    {
        $labels = Label::all('id', 'name');

        if ($labels->isEmpty()) return redirect()->route('labels.create')->withStatus('Create a label first!');

        return view('medicine.label', compact('medicine', 'labels'));
    }

    /**
     * Store the attached label to database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachLabelStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'label', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachLabelForm'), compact('medicine'))->withStatus('Label was attached to the medicine!');
    }

    /**
     * Detach the label to the medicine.
     *
     * @param  \App\Models\Medicine  $medicine
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function detachLabel(Medicine $medicine, Label $label)
    {
        $this->detach($medicine, $label);

        return redirect()->route('medicines.show', compact('medicine'))->withStatus('Label was detached to the medicine!');
    }

    /**
     * Show the form for attaching supplier.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachSupplierForm(Medicine $medicine)
    {
        $suppliers = Supplier::all('id', 'name');

        if ($suppliers->isEmpty()) return redirect()->route('suppliers.create')->withStatus('Create a supplier first!');

        return view('medicine.supplier', compact('medicine', 'suppliers'));
    }

    /**
     * Store the attached supplier to database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachSupplierStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'supplier', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachSupplierForm'), compact('medicine'))->withStatus('Supplier was attached to the medicine!');
    }

    /**
     * Detach the supplier to the medicine.
     *
     * @param  \App\Models\Medicine  $medicine
     * @param  \App\Models\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function detachSupplier(Medicine $medicine, Supplier $supplier)
    {
        $this->detach($medicine, $supplier);

        return redirect()->route('medicines.show', compact('medicine'))->withStatus('Supplier was detached to the medicine!');
    }

    /**
     * Show the form for attaching a manufacturer to medicine.
     *
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachManufacturerForm(Medicine $medicine)
    {
        $manufacturers = Manufacturer::all('id', 'name');

        if ($manufacturers->isEmpty()) return redirect()->route('manufacturers.create')->withStatus('Create a manufacturer first!');

        return view('medicine.manufacturer', compact('medicine', 'manufacturers'));
    }

    /**
     * Store the attached manufacturer to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function attachManufacturerStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'manufacturer', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachManufacturerForm'), compact('medicine'))->withStatus('Manufacturer was attached to the medicine!');
    }

    /**
     * Detach the manufacturer to the medicine.
     *
     * @param  \App\Models\Medicine $medicine
     * @param  \App\Models\Manufacturer $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function detachManufacturer(Medicine $medicine, Manufacturer $manufacturer)
    {
        $this->detach($medicine, $manufacturer);

        return redirect()->route('medicines.show', compact('medicine'))->withStatus('Manufacturer was detached to the medicine!');
    }

    /**
     * Export to excel file the list of medicines from the database.
     *
     * @return void
     */
    public function export() {
        return new MedicinesExport();
    }

    /**
     * Show the form for importing medicines.
     *
     * @return void
     */
    public function importForm() {
        return view('medicine.import');
    }

    /**
     * Import the value of excel file to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    public function import(Request $request) {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new MedicinesImport)->import($request->file('file'));

        return redirect()->route('medicines.index')->withStatus('Medicines was imported!');
    }
}
