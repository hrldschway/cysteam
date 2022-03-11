<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Exports\InventoryWithdrawalItemExport;
use App\Http\Requests\InventoryRequest;
use App\Http\Requests\InventoryWithdrawalRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\InventoryWithdrawal;
use App\Models\Item;
use App\Models\Lot;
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::all();

        return view('inventory_withdrawal.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryWithdrawalRequest $request)
    {
        $inventoryWithdrawal = new InventoryWithdrawal($request->validated());
        $inventoryWithdrawal->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal was created!');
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryWithdrawal $inventoryWithdrawal)
    {
        $employees = Employee::all();

        return view('inventory_withdrawal.edit', compact('inventoryWithdrawal', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryWithdrawalRequest $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawal->fill($request->validated())->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal was updated!');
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

    public function items(Request $request)
    {
        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->whereHas('inventories');

        $items = $items->orderBy('name')->simplePaginate(5);
        return response()->json([
            'results' => ItemResourceCollection::collection($items),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }
}
