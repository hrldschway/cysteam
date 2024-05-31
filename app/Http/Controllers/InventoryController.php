<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Exports\InventoriesExport;
use App\Http\Requests\InventoryRequest;
use App\Imports\InventoriesImport;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\Shelve;
use App\Models\Waybill;
use App\Models\Warehouse;
use App\Traits\AttachTrait;
use App\Traits\HistoryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Models\Brand;
use App\Models\NotServedItem;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Traits\InventoryTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class InventoryController extends Controller
{
    use AttachTrait, InventoryTrait, HistoryTrait;

    /**
     * Display the list of inventories.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inventories = Inventory::all();

        return $inventories->isEmpty() ? view('inventory.empty') : view('inventory.index');
    }

    public function item(Request $request, Item $item)
    {
        $inventories = $item->inventories()->relatedInventoriesOfItem($request->get('searchInventory'))->paginate(15);

        $inventories->appends(['searchInventory' => $request->get('searchInventory')]);

        return view('inventory.item', compact('item', 'inventories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $items = Item::orderBy('name')->get();

        $inventoryStates = InventoryState::getValues();

        $tradeTypes = TradeType::getValues();

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        return view('inventory.create', compact('items', 'inventoryStates', 'tradeTypes', 'warehouses', 'waybills'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InventoryRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryRequest $request)
    {
        $inventory = new Inventory($request->validated());
        $inventory->expiration_at = $request->expiration_at ? Carbon::createFromFormat('m/d/Y', $request->expiration_at) : null;
        $inventory->user()->associate($request->user())->save();

        $hasException = $this->storeInventory($inventory);

        if ($hasException) {
            return redirect()->back()->withError('Unable to generate general inventory and inventory history.');
        }

        return request()->from
            ? redirect()->route(request()->from)->withStatus('Inventory was attached!')
            : redirect()->route('inventories.show', $inventory->id)->withStatus('Inventory was created!');
    }

    public function edit(Inventory $inventory)
    {
        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        return view('inventory.edit', compact('inventory', 'warehouses'));
    }

    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $inventory->fill($request->validated());

        try {
            DB::beginTransaction();
            $previousPrice = Arr::get($inventory->getOriginal(), 'purchase_price', 0);
            $inventory->purchase_price = $request->purchase_price;
            $inventory->save();

            $hasException = $this->updateInventory($inventory, $previousPrice);

            if ($hasException) {
                return redirect()->back()->withError('Unable to generate item and inventory histories.');
            }

            DB::commit();
            return redirect()->route('inventories.show', $inventory->id)
                ->withStatus('The inventory was updated.');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Display the specified inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Inventory $inventory)
    {
        $waybills = $inventory->waybills;

        $shelves = $inventory->shelves($request->get('searchShelve'))->paginate(15);

        $shelves->appends(['searchShelve' => $request->get('searchShelve')]);

        $histories = $inventory->histories()->orderByDesc('id')->paginate(15, ['*'], 'history_page');

        return view('inventory.show', compact('inventory', 'waybills', 'shelves', 'histories'));
    }

    /**
     * Show the form for attaching a waybill.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachWaybillForm(Inventory $inventory)
    {
        $waybills = Waybill::select('id')->selectRaw("CONCAT(transaction_number, ' - ', consignee) as name")->get();

        if ($waybills->isEmpty()) return redirect()->route('waybills.create')->withStatus('Create a waybill first!');

        return view('inventory.waybill', compact('inventory', 'waybills'));
    }

    /**
     * Show the form for attaching shelve to inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachShelveForm(Inventory $inventory)
    {
        $shelves = Shelve::all('id', 'name');

        if ($shelves->isEmpty()) return redirect()->route('shelves.index')->withStatus('Create a shelve first!');

        return view('inventory.shelve', compact('inventory', 'shelves'));
    }

    /**
     * Attach the validated waybill to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachWaybillStore(Request $request, Inventory $inventory)
    {
        $this->attach($request, $inventory, 'waybill', 'single');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachWaybillForm'), compact('inventory'))->withStatus('Waybill was attached to the inventory!');
    }

    /**
     * Detach the waybill to the inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function detachWaybill(Inventory $inventory, Waybill $waybill)
    {
        $this->detach($inventory, $waybill);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Waybill was detached to the inventory!');
    }

    /**
     * Attach the validated shelve to the database
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachShelveStore(Request $request, Inventory $inventory)
    {
        $this->attach($request, $inventory, 'shelve', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachShelveForm'), compact('inventory'))->withStatus('Shelve was attached to the inventory!');
    }

    /**
     * Detach the shelve to the inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function detachShelve(Inventory $inventory, Shelve $shelve)
    {
        $this->detach($inventory, $shelve);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Shelve was detached to the inventory!');
    }

    /**
     * Get item inventories valuation.
     *
     * @return \Illuminate\Http\Response
     */
    public function valuation()
    {
        return view('inventory.valuation');
    }

    public function valuationStatistics()
    {
        $items = Item::select('id', 'price', 'item_type')
        ->whereHas('inventories', function ($query) {
            $query->where('quantity', '>', 0);
        })->get();

        $totalInventoryValue = $items->sum('inventory_value');
        $totalRetailValue = $items->sum('retail_value');
        $totalPotentialProfit = $items->sum('potential_profit');
        $totalMargin = AttributeAccessor::divnum($items->sum('potential_profit'), $items->sum('retail_value')) * 100;

        return view('inventory.valuation_statistics', 
            compact('totalInventoryValue', 'totalRetailValue', 'totalPotentialProfit', 'totalMargin')
        );
    }

    /**
     * Get the specified item inventories valuation details.
     *
     * @param  \App\Models\Item $item
     * @return \Illuminate\Http\Response
     */
    public function valuationDetails(Item $item)
    {
        $item->inventories;

        return view('inventory.valuation_details', compact('item'));
    }

    public function attachWarehouseForm(Inventory $inventory)
    {
        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        return view('inventory.attach.warehouse', compact('inventory', 'warehouses'));
    }

    public function attachWarehouseStore(Request $request, Inventory $inventory)
    {
        $inventory->warehouse_id = $request->warehouse_id;
        $inventory->save();

        return redirect()->route('inventories.show', $inventory->id)->withStatus('Warehouse was attached!');
    }

    public function detachWarehouse(Inventory $inventory)
    {
        $inventory->warehouse_id = null;
        $inventory->save();

        return redirect()->route('inventories.show', $inventory->id)->withStatus('Warehouse was detached!');
    }

    public function export(Request $request)
    {
        // dd($request->all());
        return new InventoriesExport($request);
    }

    public function importForm()
    {
        return view('inventory.import');
    }

    public function import(Request $request)
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new InventoriesImport)->import($request->file('file'));

        return redirect()->route('inventories.index')->withStatus('Inventories was imported.');
    }

    public function expiryWatcher()
    {
        return view('inventory.expiry_watcher');
    }

    public function notServedItemDetails(Request $request, Item $item)
    {
        $notServedItems = NotServedItem::where('not_served_items.item_id', $item->id)->paginate();
        return view('inventory.not_served_items_details', compact('item', 'notServedItems'));
    }

    public function warehouses(Request $request)
    {
        $warehouses = Warehouse::select('id', 'name as text');
        if ($request->search) {
            $warehouses = $warehouses->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $warehouses = $warehouses->paginate(5);

        return response()->json([
            'results' => $warehouses->items(),
            'hasMorePages' => $warehouses->hasMorePages()
        ]);
    }

    public function splitInventory(Inventory $inventory)
    {
        return view('inventory.split_inventory', compact('inventory'));
    }

    public function stockingLevelMonitoring()
    {
        return view('inventory.stocking_level_monitoring');
    }

    public function brands(Request $request)
    {
        $query = Brand::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}
        
		$perPage = 5;
        $query = $query->paginate($perPage);
        $currentPage = $query->currentPage();
        $items = ($currentPage === 1) ? 
        collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true])
        : collect($query->items());

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function suppliers(Request $request)
    {
        $query = Supplier::whereHas('purchaseOrders');

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}
        
		$perPage = 5;
        $query = $query->paginate($perPage);
        $currentPage = $query->currentPage();
        $items = ($currentPage === 1) ? 
        collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true])
        : collect($query->items());

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function items(Request $request)
	{
        $query = Item::query();

		$query->select('id')->selectRaw('name as text');

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}

    public function purchaseOrders(Request $request)
    {
        $query = PurchaseOrder::whereHas('supplier');

		$query->select('id')->selectRaw("CONCAT(name, ' (', purchase_order_no, ')') as text");

		if ($request->search) {
			$query->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('purchase_order_no', 'LIKE', '%' . $request->search . '%');
		}
        
		$perPage = 5;
        $query = $query->paginate($perPage);
        $currentPage = $query->currentPage();
        $items = ($currentPage === 1) ? 
        collect($query->items())->prepend(['id' => 'All', 'text' => 'All', 'selected' => true])
        : collect($query->items());

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function reorderPoint()
    {
        return view('inventory.reorder_point');
    }
}
