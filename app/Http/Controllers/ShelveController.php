<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShelveRequest;
use App\Models\Inventory;
use App\Models\Shelve;
use Illuminate\Http\Request;
use App\Traits\AttachTrait;

class ShelveController extends Controller
{
    use AttachTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $shelves = Shelve::where('name', 'LIKE', '%' . $request->get('searchShelve') . '%')->paginate(15);

        $shelves->appends(['searchShelve' => $request->get('searchShelve')]);

        return view('shelve.index', compact('shelves'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('shelve.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ShelveRequest $request)
    {
        $shelve = new Shelve($request->validated());
        $shelve->save();

        return redirect()->route('shelves.index')->withStatus('Supplier was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Shelve $shelve)
    {
        $inventories = $shelve->inventories()
            ->whereHas('medicine', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->get('searchInventory') . '%');
            })->paginate(15);

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);
        return view('shelve.show', compact('shelve', 'inventories'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function edit(Shelve $shelve)
    {
        return view('shelve.edit', compact('shelve'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function update(ShelveRequest $request, Shelve $shelve)
    {
        $shelve->fill($request->validated())->save();

        return redirect()->route('shelves.show', compact('shelve'))->withStatus('Shelve was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shelve $shelve)
    {
        $shelve->delete();

        return redirect()->route('shelves.index')->withStatus('Shelve was deleted!');
    }

    /**
     * Show the form for attaching a waybill.
     *
     * @param Shelve $inventory
     * @return void
     */
    public function attachInventoryForm(Shelve $shelve)
    {
        // Get the inventory id and medicine name
        $inventories = Inventory::select('inventories.*')
            ->join('medicines', 'inventories.medicine_id', 'medicines.id')
            ->select('inventories.id', 'medicines.name')->get();

        if (!$inventories->count()) {
            return redirect()->route('inventories.create')->withStatus('Create a inventory first!');
        }

        return view('shelve.inventory', compact('shelve', 'inventories'));
    }

    /**
     * Attach the validated inventory to the database.
     *
     * @param Request $request
     * @param Shelve $shelve
     * @return void
     */
    public function attachInventoryStore(Request $request, Shelve $shelve)
    {
        $this->attach($request, $shelve, 'inventory', 'multiple');

        return redirect()->route('shelves.show', compact('shelve'))->withStatus('Inventory was attached to the shelve!');
    }

    /**
     * Detach the inventory to the shelve.
     * 
     * @param Shelve $shelve
     * @param Inventory $inventory
     * @return void
     */
    public function detachInventory(Shelve $shelve, Inventory $inventory)
    {
        $this->detach($shelve, $inventory);

        return redirect()->route('shelves.show', compact('shelve'))->withStatus('Inventory was detached to the shelve!');
    }
}
