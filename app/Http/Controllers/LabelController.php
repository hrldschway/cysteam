<?php

namespace App\Http\Controllers;

use App\Http\Requests\LabelRequest;
use App\Models\Label;
use App\Models\Item;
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
        $items = $label->items($request->get('searchItem'))->paginate(15);

        return view('label.show', compact('label', 'items'));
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
     * Show the form for attaching a item.
     *
     * @param  \App\Models\Label  $label
     * @return \Illuminate\Http\Response
     */
    public function attachItemForm(Label $label)
    {
        $items = Item::all('id', 'name');

        if ($items->isEmpty()) return redirect()->route('items.create')->withStatus('Create a item first!');

        return view('label.item', compact('label', 'items'));
    }

    /**
     * Attach the validated item to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Label $label
     * @return \Illuminate\Http\Response
     */
    public function attachItemStore(Request $request, Label $label)
    {
        $this->attach($request, $label, 'item', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'labels.show' : 'labels.attachItemForm'), compact('label'))->withStatus('Item was attached to the inventory!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param \App\Models\Label     $label
     * @param \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function detachItem(Label $label, Item $item)
    {
        $this->detach($label, $item);

        return redirect()->route('labels.show', compact('label'))->withStatus('Item was detached to the label!');
    }
}
