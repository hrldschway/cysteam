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
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $manufacturers = Manufacturer::where('name', 'LIKE', '%' . $request->get('searchManufacturer') . '%')->paginate(15);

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
        $manufacturer = new Manufacturer($request->validated());
        $manufacturer->save();

        return redirect()->route('manufacturers.index')->withStatus('Manufacturer was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Manufacturer $manufacturer)
    {
        $searchQuery = $request->get('searchMedicine');

        $medicines = $manufacturer->medicines()
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('generic_name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('effects', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('item_price', 'LIKE', '%' . $searchQuery . '%');
            })->paginate(15);

        $medicines->appends(['searchMedicine' => $searchQuery]);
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
        return view('manufacturer.edit', compact('manufacturer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function update(ManufacturerRequest $request, Manufacturer $manufacturer)
    {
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
        $manufacturer->delete();

        return redirect()->route('manufacturers.index')->withStatus('Manufacturer was deleted!');
    }

    /**
     * Show the form for attaching a medicine.
     *
     * @param Manufacturer $manufacturer
     * @return void
     */
    public function attachMedicineForm(Manufacturer $manufacturer)
    {
        // Get the all medicine
        $medicines = Medicine::all('id', 'name');

        if (!$medicines->count()) {
            return redirect()->route('medicines.create')->withStatus('Create a medicine first!');
        }

        return view('manufacturer.medicine', compact('manufacturer', 'medicines'));
    }

    /**
     * Store the attached medicine to the database
     *
     * @param Request $request
     * @param Manufacturer $manufacturer
     * @return void
     */
    public function attachMedicineStore(Request $request, Manufacturer $manufacturer)
    {
        $this->attach($request, $manufacturer, 'medicine', 'multiple');

        return redirect()->route('manufacturers.show', compact('manufacturer'))->withStatus('Medicine was attached to the manufacturer!');
    }


    /**
     * Detach the medicine to the manufacturer.
     * 
     * @param Manufacturer $manufacturer
     * @param Medicine $medicine
     * @return void
     */
    public function detachMedicine(Manufacturer $manufacturer, Medicine $medicine)
    {
        $this->detach($manufacturer, $medicine);

        return redirect()->route('manufacturers.show', compact('manufacturer'))->withStatus('Medicine was detached to the manufacturer!');
    }
}
