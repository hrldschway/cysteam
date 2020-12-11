<?php

namespace App\Http\Controllers;

use App\Http\Requests\LabelRequest;
use App\Models\Label;
use App\Models\Medicine;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class LabelController extends Controller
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
        $labels = Label::searchLabels($request->get('searchLabel'))->paginate(15);

        $labels->appends(['searchLabel' => $request->get('searchLabel')]);

        return view('label.index', compact('labels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('label.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(LabelRequest $request)
    {
        $label = new Label($request->validated());

        $label->save();

        return redirect()->route('labels.index')->withStatus('Label was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Label $label)
    {
        $medicines = $label->medicines($request->get('searchMedicine'))->paginate(15);

        return view('label.show', compact('label', 'medicines'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function edit(Label $label)
    {
        return view('label.edit', compact('label'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function update(LabelRequest $request, Label $label)
    {
        $label->fill($request->validated())->save();

        return redirect()->route('labels.show', compact('label'))->withStatus('Label was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function destroy(Label $label)
    {
        $label->delete();

        return redirect()->route('labels.index')->withStatus('Label was deleted!');
    }

    /**
     * Show the form for attaching a medicine.
     *
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function attachMedicineForm(Label $label)
    {
        $medicines = Medicine::all('id', 'name');

        if ($medicines->isEmpty()) return redirect()->route('medicines.create')->withStatus('Create a medicine first!');

        return view('label.medicine', compact('label', 'medicines'));
    }

    /**
     * Attach the validated medicine to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Label $label
     * @return \Illuminate\Http\Response
     */
    public function attachMedicineStore(Request $request, Label $label)
    {
        $this->attach($request, $label, 'medicine', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'labels.show' : 'labels.attachMedicineForm'), compact('label'))->withStatus('Medicine was attached to the inventory!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param \App\Models\Label     $label
     * @param \App\Models\Medicine  $medicine
     * @return \Illuminate\Http\Response
     */
    public function detachMedicine(Label $label, Medicine $medicine)
    {
        $this->detach($label, $medicine);

        return redirect()->route('labels.show', compact('label'))->withStatus('Medicine was detached to the label!');
    }
}
