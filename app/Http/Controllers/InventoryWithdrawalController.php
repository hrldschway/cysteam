<?php

namespace App\Http\Controllers;

use App\Enums\GeneralInventoryType;
use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Exports\InventoryWithdrawalItemExport;
use App\Http\Requests\InventoryRequest;
use App\Http\Requests\InventoryWithdrawalRequest;
use App\Http\Resources\ItemResourceCollection;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalGroup;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use App\Models\Lot;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Waybill;
use App\Traits\InventoryWithdrawalItemTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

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

        $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT());

        return request()->from
            ? redirect()->route(request()->from)->withStatus('Inventory was attached!')
            : redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory was created!');
    }

    public function export(InventoryWithdrawal $inventoryWithdrawal)
    {
        return new InventoryWithdrawalItemExport($inventoryWithdrawal);
    }

    public function items(Request $request, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems->pluck('item_id')->toArray();

        $items = Item::select('id', 'name as text')
            ->where('name', 'LIKE', '%' . $request->search . '%');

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

    public function suppliers(Request $request)
    {
        $suppliers = Supplier::where('is_principal', 1);

        $suppliers->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $suppliers = $suppliers->paginate(5);

        return response()->json([
            'results' => $suppliers->items(),
            'hasMorePages' => $suppliers->hasMorePages()
        ]);
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $customers->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $customers->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $customers = $customers->paginate(5);

        return response()->json([
            'results' => $customers->items(),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }

    public function suppliersList()
    {
        return view('inventory_withdrawal.suppliers_list');
    }

    public function supplierInventoryWithdrawal(Request $request, Supplier $supplier)
    {
        if (!$request->start && !$request->filter == 'range') {
            $now = Carbon::now();
            // Todo: get url from route
            return redirect("supplier-inventory-withdrawals/suppliers-list/" . $supplier->id . "?filter=range&start=" . $now->startOfMonth()->format('Y-m-d') . "&end=" . $now->endOfMonth()->format('Y-m-d'));
        }
        return view('inventory_withdrawal.supplier_inventory_withdrawal', compact('supplier'));
    }
}
