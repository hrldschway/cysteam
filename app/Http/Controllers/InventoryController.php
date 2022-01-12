<?php

namespace App\Http\Controllers;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Exports\InventoriesExport;
use App\Http\Requests\InventoryRequest;
use App\Imports\InventoriesImport;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Item;
use App\Models\Shelve;
use App\Models\Waybill;
use App\Models\History;
use App\Models\Warehouse;
use App\Traits\AttachTrait;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;

class InventoryController extends Controller
{
    use AttachTrait, GeneralInventorable, HistoryTrait;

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
        $items = Item::all();
        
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

        $inventory->user()->associate($request->user())->save();
        
        $this->generateGeneralInventory($inventory);

        if ($request->lot_number && $request->lot_expiration_date) {

            $lot = Lot::where('lot_number', $request->lot_number)->first();

            if (!$lot) {
                $lot = new Lot();
                $lot->lot_number = $request->lot_number;
                $lot->expiration_date = $request->lot_expiration_date;

                $lot->save();
            }

            $lot->inventories()->attach($inventory);
        }

        return request()->from
            ? redirect()->route(request()->from)->withStatus('Inventory was attached!')
            : redirect()->route('inventories.show', $inventory->id)->withStatus('Inventory was created!');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        Validator::make($request->all(), [
            'purchase_price' => ['required', 'min:0', 'numeric', function($attribute, $value, $onFailure) use($inventory) {
                $inventory->purchase_price == $value 
                    ? $onFailure('The purchase price was not changed.') 
                    : null; 

                Str::contains($value, '-') 
                    ? $onFailure('Enter a valid ' . str_replace('_', ' ', $attribute) . '.') 
                    : null;
            }],
        ])->validate();
        try {
            DB::beginTransaction();
            $previousPrice = $inventory->purchase_price;
            $inventory->purchase_price = $request->purchase_price;
            $inventory->save();
    
            $history = new History();
            $history->user_id = auth()->user()->id;
            $history->source_type = Inventory::class;
            $history->source_id = $inventory->id;
            $history->description = object_get($inventory->item, 'name_with_brand', null) 
                . ' with Inventory #' . $inventory->id . ' purchase price was updated to '
                . money($inventory->purchase_price ?? 0, 'PHP') . ' from ' . money($previousPrice ?? 0, 'PHP') . '.';
            $history->save();
            DB::commit();
            return redirect()->route('inventories.show', $inventory->id)
                ->withStatus('The inventory purchase price was updated.');
        } catch(\Throwable $th) {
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
        
        $lots = $inventory->lots;

        $histories = $inventory->histories()->orderByDesc('id')->paginate(15, ['*'], 'history_page');

        return view('inventory.show', compact('inventory', 'waybills', 'shelves', 'lots', 'histories'));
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

        if ($shelves->isEmpty()) return redirect()->route('shelves.create')->withStatus('Create a shelve first!');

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
     * Show the form for attaching the lot to inventory.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachLotForm(Request $request, Inventory $inventory)
    {
        $request->session()->keep(['active']);

        $lots = Lot::all('id', 'lot_number as name');

        return view('inventory.lot', compact('inventory', 'lots'));
    }

    /**
     * Store the attached lot to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function attachLotStore(Request $request, Inventory $inventory)
    {
        $this->attach($request, $inventory, 'Lot', 'single');

        return redirect()->route(($request->submit === 'Add' ? 'inventories.show' : 'inventories.attachLotForm'), compact('inventory'))->withStatus('Lot was attached to the inventory!');
    }

    /**
     * Detach the lot to the inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @param  \App\Models\Lot $lot
     * @return \Illuminate\Http\Response
     */
    public function detachLot(Inventory $inventory, Lot $lot)
    {
        $this->detach($inventory, $lot);

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Lot was detached to the inventory!');
    }

    /**
     * Get item inventories valuation.
     *
     * @return \Illuminate\Http\Response
     */
    public function valuation()
    {
        $allItems = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->get();

        $items = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->paginate(15);

        $inventories = Inventory::where('quantity', '>', 0)->get();

        $total_inventory_value = 0;
        $total_retail_value = 0;
        $potential_profit = 0;
        $margin = 0;
        
        if ($allItems->isNotEmpty()) {
            foreach ($allItems as $item) {
                $cost = 0;
                $value = $item->inventories->sum('quantity') * ($item->price);
    
                foreach ($item->inventories as $inventory) {
                    $cost += $inventory->quantity * ($inventory->purchase_price / getBaseValueWithTax());
                }
    
                $total_inventory_value += $cost;
                $total_retail_value += $value;
                $potential_profit += $value - $cost;
            }
    
            $margin =  (AttributeAccessor::divnum(($total_retail_value - $total_inventory_value), $total_retail_value)) * 100;
        }

        return $inventories->isEmpty() ? view('inventory.empty_valuation') : view('inventory.valuation', compact('items', 'inventories', 'total_inventory_value', 'total_retail_value', 'potential_profit', 'margin')); 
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

    public function importForm() {
        return view('inventory.import');
    }

    public function import(Request $request) {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
            )->validate();
            
        (new InventoriesImport)->import($request->file('file'));
            
        return redirect()->route('inventories.index')->withStatus('Inventories was imported.');
    }
}
