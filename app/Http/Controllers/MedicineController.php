<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicineRequest;
use App\Models\Medicine;
use App\Models\Label;
use App\Models\Inventory;
use App\Models\Supplier;
use App\Models\Manufacturer;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $medicines = Medicine::paginate(15);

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
        return view('medicine.show', compact('medicine'));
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

    /**
     * Show the form for attaching label.
     *
     * @param Medicine $medicine
     * @return void
     */
    public function attachLabelForm(Medicine $medicine)
    {
        // Get all labels.
        $labels = Label::all('id', 'name');

        if(!$labels->count()) {
            return redirect()->route('labels.create')->withStatus('Create a label first!');
        }

        return view('medicine.label', compact('medicine', 'labels'));
    }

    /**
     * Store the attached label to database.
     *
     * @param Request $request
     * @param Medicine $medicine
     * @return void
     */
    public function attachLabelStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'label', 'multiple');
        
        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachLabelForm'), compact('medicine'))->withStatus('Label was attached to the medicine!');
    }

    /**
     * Show the form for attaching supplier.
     *
     * @param Medicine $medicine
     * @return void
     */
    public function attachSupplierForm(Medicine $medicine)
    {
        // Get all suppliers.
        $suppliers = Supplier::all('id', 'name');

        if(!$suppliers->count()) {
            return redirect()->route('suppliers.create')->withStatus('Create a supplier first!');
        }

        return view('medicine.supplier', compact('medicine', 'suppliers'));
    }

    /**
     * Store the attached supplier to database.
     *
     * @param Request $request
     * @param Medicine $medicine
     * @return void
     */
    public function attachSupplierStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'supplier');

        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachSupplierForm'), compact('medicine'))->withStatus('Supplier was attached to the medicine!');
    }

    /**
     * Show the form for attaching a manufacturer to medicine.
     *
     * @param Medicine $medicine
     * @return void
     */
    public function attachManufacturerForm(Medicine $medicine)
    {
        // Get all manufacturers.
        $manufacturers = Manufacturer::all('id', 'name');

        if(!$manufacturers->count()) {
            return redirect()->route('manufacturers.create')->withStatus('Create a manufacturer first!');
        }

        return view('medicine.manufacturer', compact('medicine', 'manufacturers'));
    }

    /**
     * Store the attached manufacturer to the database.
     *
     * @param Request $request
     * @param Medicine $medicine
     * @return void
     */
    public function attachManufacturerStore(Request $request, Medicine $medicine)
    {
        $this->attach($request, $medicine, 'manufacturer');

        return redirect()->route(($request->submit === 'Add' ? 'medicines.show' : 'medicines.attachManufacturerForm'), compact('medicine'))->withStatus('Manufacturer was attached to the medicine!');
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
