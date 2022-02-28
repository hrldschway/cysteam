<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Exports\InventoryCountDiscrepancyExport;
use App\Models\Item;
use App\Models\InventoryCountDiscrepancy;
use App\Http\Resources\ItemResourceCollection;
use App\Traits\GeneralInventorable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InventoryCountDiscrepancyController extends Controller
{
    use GeneralInventorable;

    public function index()
    {
        $inventoryCountDiscrepancies = InventoryCountDiscrepancy::all();

        return $inventoryCountDiscrepancies->isEmpty() ? view('inventory_count_discrepancy.empty') : view('inventory_count_discrepancy.index');
    }

    public function create()
    {
        return view('inventory_count_discrepancy.create');
    }

    public function edit(InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        return view('inventory_count_discrepancy.edit', compact('inventoryCountDiscrepancy'));
    }

    public function items(Request $request)
    {
        $itemsWithCurrentDateInventoryCountDiscrepancy = Item::select('id')
            ->whereHas('inventoryCountDiscrepancies', function($query) { 
                $query->whereDate('date', '=', Carbon::today());
            })->pluck('id');

        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->whereNotIn('id', $itemsWithCurrentDateInventoryCountDiscrepancy)
            ->orderBy('name')
            ->simplePaginate(5);
        
        return response()->json(['results' => ItemResourceCollection::collection($items), 
            'hasMorePages' => $items->hasMorePages()]);
    }

    public function inventoryPurchasePrice(InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        return view('inventory_count_discrepancy.inventory.update_purchase_price', compact('inventoryCountDiscrepancy'));
    }

    public function inventoryPurchasePriceStore(Request $request, InventoryCountDiscrepancy $inventoryCountDiscrepancy)
    {
        Validator::make($request->all(), [
            'purchase_price' => ['required', 'numeric', 'min:0.1']
        ])->validate();

        $inventory = $inventoryCountDiscrepancy->inventory;
        $inventory->purchase_price = $request->purchase_price;
        $inventory->save();
        
        $statusMessage = 'The Cost for ' 
            . $inventoryCountDiscrepancy->item->name . ($inventoryCountDiscrepancy->item->brand 
                    ? ' (' . object_get($inventoryCountDiscrepancy->item->brand, 'name', null) . ')' 
                    : null)
            . ' was updated!';
        
        session()->flash('status', $statusMessage);

        return redirect()->route('inventoryCountDiscrepancies.index');
    }

    public function export(Request $request)
    {
        return new InventoryCountDiscrepancyExport($request);
    }
}
