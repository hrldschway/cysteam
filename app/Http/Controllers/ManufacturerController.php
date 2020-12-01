<?php

namespace App\Http\Controllers;

use App\Http\Requests\ManufacturerRequest;
use App\Models\Manufacturer;
use App\Models\Medicine;
use Illuminate\Http\Request;

use App\Traits\AttachTrait;

class ManufacturerController extends Controller
{
    use AttachTrait;
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Manufacturer::class);

        $manufacturers = Manufacturer::searchManufacturers($request->get('searchManufacturer'))->paginate(15);

        $manufacturers->appends(['searchManufacturer' => $request->get('searchManufacturer')]);

        return view('manufacturer.index', compact('manufacturers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Manufacturer::class);

        return view('manufacturer.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ManufacturerRequest $request)
    {
        $this->authorize('create', Manufacturer::class);

        $manufacturer = new Manufacturer($request->validated());

        $manufacturer->save();

        return redirect()->route('manufacturers.index')->withStatus('Manufacturer was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Manufacturer $manufacturer)
    {
        $this->authorize('view', $manufacturer);

        $medicines = $manufacturer->medicines($request->get('searchMedicine'))->paginate(15);

        $medicines->appends(['searchMedicine' => $request->get('searchMedicine')]);

        return view('manufacturer.show', compact('manufacturer', 'medicines'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function edit(Manufacturer $manufacturer)
    {
        $this->authorize('update', $manufacturer);

        return view('manufacturer.edit', compact('manufacturer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\ManufacturerRequest  $request
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function update(ManufacturerRequest $request, Manufacturer $manufacturer)
    {
        $this->authorize('update', $manufacturer);

        $manufacturer->fill($request->validated())->save();

        return redirect()->route('manufacturers.show', compact('manufacturer'))->withStatus('Manufacturer was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Manufacturer $manufacturer)
    {
        $this->authorize('forceDelete', $manufacturer);

        $manufacturer->delete();

        return redirect()->route('manufacturers.index')->withStatus('Manufacturer was deleted!');
    }

    /**
     * Show the form for attaching a medicine.
     *
     * @param  \App\Models\Manufacturer $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function attachMedicineForm(Manufacturer $manufacturer)
    {
        $this->authorize('update', $manufacturer);

        $medicines = Medicine::all('id', 'name');

        if ($medicines->isEmpty()) return redirect()->route('medicines.create')->withStatus('Create a medicine first!');

        return view('manufacturer.medicine', compact('manufacturer', 'medicines'));
    }

    /**
     * Store the attached medicine to the database
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function attachMedicineStore(Request $request, Manufacturer $manufacturer)
    {
        $this->authorize('update', $manufacturer);

        $this->attach($request, $manufacturer, 'medicine', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'manufacturers.show' : 'manufacturers.attachMedicineForm'), compact('manufacturer'))->withStatus('Medicine was attached to the manufacturer!');
    }


    /**
     * Detach the medicine to the manufacturer.
     *
     * @param  \App\Models\Manufacturer  $manufacturer
     * @param  \App\Models\Medicine $medicine
     * @return \Illuminate\Http\Response
     */
    public function detachMedicine(Manufacturer $manufacturer, Medicine $medicine)
    {
        $this->authorize('update', $manufacturer);

        $this->detach($manufacturer, $medicine);

        return redirect()->route('manufacturers.show', compact('manufacturer'))->withStatus('Medicine was detached to the manufacturer!');
    }
}
