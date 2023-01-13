<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Exports\InventoryWithdrawalItemExport;
use App\Http\Requests\InventoryRequest;
use App\Http\Requests\InventoryWithdrawalRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Waybill;
use App\Traits\InventoryWithdrawalItemTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InventoryWithdrawalController extends Controller
{
    use InventoryWithdrawalItemTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inventory_withdrawal.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventories = $inventoryWithdrawal->inventories($request->get('searchInventory'))->paginate(15, ['*'], 'inventories_page');

        return view('inventory_withdrawal.show', compact('inventoryWithdrawal', 'inventories'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawal->delete();

        return redirect()->route('inventoryWithdrawals.index')->withStatus('Inventory withdrawal was deleted!');
    }

    public function submit(InventoryWithdrawal $inventoryWithdrawal)
    {
        if ($inventoryWithdrawal->is_submitted) {
            return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('This was already submitted.');
        }
        
        $response = json_decode($this->withdrawItem($inventoryWithdrawal)->content(), true);
        
        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->with($response['type'], $response['message']);
    }

	// Todo: Add validation. Item with type of goods only.
    public function createInventory(Request $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $items = Item::where('item_type', ItemType::GOODS)->get();
        
        $inventoryStates = InventoryState::getValues();

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory_withdrawal.add_inventory.inventory', compact('items', 'inventoryStates', 'warehouses', 'waybills', 'inventoryWithdrawal'));
    }

	// Todo: Add validation. Item with type of goods only.
    public function storeInventory(InventoryRequest $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventory = new Inventory($request->validated());

        $inventory->expiration_at = $request->expiration_at ? Carbon::createFromFormat('m/d/Y', $request->expiration_at) : null;

        $inventory->source_type = get_class($inventoryWithdrawal);
        $inventory->source_id = $inventoryWithdrawal->id;

        $inventory->user()->associate($request->user())->save();
        
        $this->generateGeneralInventory($inventory);

        return request()->from
            ? redirect()->route(request()->from)->withStatus('Inventory was attached!')
            : redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory was created!');
    }

    public function export(InventoryWithdrawal $inventoryWithdrawal)
    {
        return new InventoryWithdrawalItemExport($inventoryWithdrawal);
    }

    // public function items(Request $request)
    // {
    //     $items = Item::select('id', 'name as text')
    //         ->where('name', 'LIKE', '%' . $request->search . '%')
    //         ->whereHas('inventories');

    //     $items = $items->orderBy('name')->simplePaginate(5);
    //     return response()->json([
    //         'results' => ItemResourceCollection::collection($items),
    //         'hasMorePages' => $items->hasMorePages()
    //     ]);
    // }

    public function items(Request $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems->pluck('item_id')->toArray();
        // $supplier = Supplier::find($request->selectedSupplier);
        // $category = Category::find($request->selectedCategory);

        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

        // $items->whereNotIn('id', $inventoryWithdrawalItems)
        //     ->when($supplier && !$category, function($query) use($supplier, $inventoryWithdrawalItems) {
        //         $supplierItems = $supplier->supplierItems()
        //             ->pluck('item_id')->diff($inventoryWithdrawalItems);
        //         $query->whereIn('id', $supplierItems);
        //     })->when($category && !$supplier, function($query) use($category) {
        //         $query->where('category_id', $category->id);
        //     })->when($category && $supplier, function($query) use($category, $supplier) {
        //         $supplierItemIds = $supplier->supplierItems->pluck('item_id');
        //         $query->whereIn('id', $supplierItemIds)->where('category_id', $category->id);
        //     });

        $items = $items->orderBy('name')->simplePaginate(5);
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }
    
    public function inventoryWithdrawalPrint(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        return view('inventory_withdrawal.print', compact('inventoryWithdrawal', 'inventoryWithdrawalItem'));
    }
}
