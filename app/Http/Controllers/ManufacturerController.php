<?php

namespace App\Http\Controllers;

use App\Http\Requests\ManufacturerRequest;
use App\Models\Manufacturer;
use App\Models\Item;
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
    public function index()
    {
        return view('manufacturer.index');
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
        $items = $manufacturer->items($request->get('searchItem'))->paginate(15);

        $items->appends(['searchItem' => $request->get('searchItem')]);

        return view('manufacturer.show', compact('manufacturer', 'items'));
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
     * Show the form for attaching a item.
     *
     * @param  \App\Models\Manufacturer $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function attachItemForm(Manufacturer $manufacturer)
    {
        $items = Item::all('id', 'name');

        if ($items->isEmpty()) return redirect()->route('items.create')->withStatus('Create a item first!');

        return view('manufacturer.item', compact('manufacturer', 'items'));
    }

    /**
     * Store the attached item to the database
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Manufacturer  $manufacturer
     * @return \Illuminate\Http\Response
     */
    public function attachItemStore(Request $request, Manufacturer $manufacturer)
    {
        $this->attach($request, $manufacturer, 'item', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'manufacturers.show' : 'manufacturers.attachItemForm'), compact('manufacturer'))->withStatus('Item was attached to the manufacturer!');
    }


    /**
     * Detach the item to the manufacturer.
     *
     * @param  \App\Models\Manufacturer  $manufacturer
     * @param  \App\Models\Item $item
     * @return \Illuminate\Http\Response
     */
    public function detachItem(Manufacturer $manufacturer, Item $item)
    {
        $this->detach($manufacturer, $item);

        return redirect()->route('manufacturers.show', compact('manufacturer'))->withStatus('Item was detached to the manufacturer!');
    }
}
