<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\CartItem;
use App\Models\InventoryAdjustment;
use App\Models\ReceiptEntry;
use App\Models\Refund;
use App\Models\EndingInventory;
use App\Models\ItemEndingInventory;
use App\Models\GeneralInventory;
use App\Http\Requests\EndingInventoryRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EndingInventoryController extends Controller
{
    public function index()
    {
        $endingInventories = EndingInventory::all();

        return $endingInventories->isEmpty() ? view('endingInventory.empty') : view('endingInventory.index');
    }

    public function create()
    {
        return view('endingInventory.create');
    }

    public function store(EndingInventoryRequest $request)
    {
        $endingInventory = new EndingInventory($request->validated());
        $endingInventory->requested_at = Carbon::createFromFormat('m/d/Y', $request->requested_at);
        $endingInventory->user_id = auth()->user()->id;
        $endingInventory->save();

        return redirect()->route('endingInventories.show', $endingInventory->id)->withStatus('The ending inventory was created.');
    }

    public function show(EndingInventory $endingInventory)
    {
        return view('endingInventory.show', compact('endingInventory'));
    }

    public function edit(EndingInventory $endingInventory)
    {
        return view('endingInventory.edit', compact('endingInventory'));
    }

    public function update(EndingInventoryRequest $request, EndingInventory $endingInventory)
    {
        $endingInventory->fill($request->validated());
        $endingInventory->requested_at = Carbon::createFromFormat('m/d/Y', $request->requested_at);
        $endingInventory->user_id = auth()->user()->id;
        $endingInventory->save();

        return redirect()->route('endingInventories.show', $endingInventory->id)->withStatus('The ending inventory was updated.');
    }

    public function destroy(EndingInventory $endingInventory)
    {
        $endingInventory->delete();

        return redirect()->route('endingInventories.index')->withStatus('The ending inventory was deleted.');
    }
}
