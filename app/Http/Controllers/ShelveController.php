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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Shelve::class);

        $shelves = Shelve::searchShelves($request->get('searchShelve'))->paginate(15);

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
        $this->authorize('create', Shelve::class);

        return view('shelve.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\ShelveRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ShelveRequest $request)
    {
        $this->authorize('create', Shelve::class);

        $shelve = new Shelve($request->validated());

        $shelve->save();

        return redirect()->route('shelves.index')->withStatus('Supplier was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Shelve $shelve)
    {
        $this->authorize('view', $shelve);

        $inventories = $shelve->inventories($request->get('searchInventory'))->paginate(15);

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
        $this->authorize('update', $shelve);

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
        $this->authorize('update', $shelve);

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
        $this->authorize('forceDelete', $shelve);

        $shelve->delete();

        return redirect()->route('shelves.index')->withStatus('Shelve was deleted!');
    }

    /**
     * Show the form for attaching a waybill.
     *
     * @param  \App\Models\Shelve $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachInventoryForm(Shelve $shelve)
    {
        $this->authorize('update', $shelve);

        $inventories = Inventory::inventoryWithMedicineName()->get();

        if ($inventories->isEmpty()) return redirect()->route('inventories.create')->withStatus('Create an inventory first!');

        return view('shelve.inventory', compact('shelve', 'inventories'));
    }

    /**
     * Attach the validated inventory to the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shelve  $shelve
     * @return \Illuminate\Http\Response
     */
    public function attachInventoryStore(Request $request, Shelve $shelve)
    {
        $this->authorize('update', $shelve);

        $this->attach($request, $shelve, 'inventory', 'multiple');

        return redirect()->route('shelves.show', compact('shelve'))->withStatus('Inventory was attached to the shelve!');
    }

    /**
     * Detach the inventory to the shelve.
     *
     * @param  \App\Models\Shelve  $shelve
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function detachInventory(Shelve $shelve, Inventory $inventory)
    {
        $this->authorize('update', $shelve);

        $this->detach($shelve, $inventory);

        return redirect()->route('shelves.show', compact('shelve'))->withStatus('Inventory was detached to the shelve!');
    }
}
