<?php

namespace App\Http\Controllers;

use App\Exports\InventoriesExport;
use App\Imports\InventoriesImport;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\Item;
use App\Models\Shelve;
use App\Models\Waybill;
use App\Enums\InventoryState;
use App\Enums\GeneralInventoryType;
use App\Enums\PurchaseOrderState;
use App\Enums\TradeType;
use App\Http\Requests\InventoryRequest;
use App\Models\PurchaseOrderItem;
use App\Models\Warehouse;
use App\Traits\AttachTrait;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
        return view('inventory.index');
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

        if ($request->purchase_order_item_id) {
            DB::transaction(function () use ($request, $inventory) {
                $purchaseOrderItem = PurchaseOrderItem::find($request->purchase_order_item_id);

                Validator::make($request->all(), [
                    'quantity' => ['bail', 'required', 'numeric', 'min:1', 'lte:' . abs($purchaseOrderItem->receiptEntry->received_quantity - $purchaseOrderItem->inventories->sum('quantity'))]
                ])->validate();

                $inventory->purchase_order_item_id = $request->purchase_order_item_id;

                $inventory->user()->associate($request->user())->save();
                
                $this->generateGeneralInventory($inventory->purchaseOrderItem->receiptEntry, GeneralInventoryType::getValue('DEBIT'), $inventory->quantity);

                $this->generateHistory($inventory);

                $inventoryQuantity = $purchaseOrderItem->inventories->sum('quantity') + $inventory->quantity;

                if ($inventoryQuantity == $purchaseOrderItem->receiptEntry->received_quantity) {
                    $purchaseOrder = $purchaseOrderItem->purchaseOrder;
                    
                    $withGeneralInventoryCount = $purchaseOrder->purchaseOrderItems()->whereHas('receiptEntry', function($query) { $query->whereHas('generalInventory'); })->count();
                    $purchaseOrderItemsCount = $purchaseOrder->purchaseOrderItems->count();
            
                    if(($purchaseOrderItemsCount - $withGeneralInventoryCount) === 0) {
                        $purchaseOrder->state = PurchaseOrderState::getValue('COMPLETED');
                        $purchaseOrder->save();
                    }
                }
            });
        } else {
            $inventory->user()->associate($request->user())->save();
            
            $this->generateGeneralInventory($inventory);
        }
        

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

        return view('inventory.show', compact('inventory', 'waybills', 'shelves', 'lots'));
    }

    /**
     * Show the form for editing the specified inventory.
     *
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit(Inventory $inventory)
    {
        $items = Item::whereHas('brand')->get();

        $inventoryStates = InventoryState::getValues();

        $tradeTypes = TradeType::getValues();

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        $waybills = Waybill::all('id', 'transaction_number', 'consignee');

        $lot = $inventory->lots->first();

        return view('inventory.edit', compact('inventory', 'items', 'inventoryStates', 'tradeTypes', 'warehouses', 'waybills', 'lot'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\InventoryRequest $request
     * @param  \App\Models\Inventory $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $inventory->fill($request->validated());

        $inventory->user()->associate($request->user())->save();

        if ($request->lot_number && $request->lot_expiration_date) {
            $lot = $inventory->lots->first();
            $lot->lot_number = $request->lot_number;
            $lot->expiration_date = $request->lot_expiration_date;
            $lot->save();
        }

        return redirect()->route('inventories.show', compact('inventory'))->withStatus('Inventory was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventories.index')->withStatus('Inventory was deleted!');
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
                $value = $item->inventories->sum('quantity') * $item->price;
    
                foreach ($item->inventories as $inventory) {
                    $cost += $inventory->quantity * $inventory->purchase_price;
                }
    
                $total_inventory_value += $cost;
                $total_retail_value += $value;
                $potential_profit += $value - $cost;
            }
    
            $margin = (($total_retail_value - $total_inventory_value) / $total_retail_value) * 100;
        }

        return view('inventory.valuation', compact('items', 'inventories', 'total_inventory_value', 'total_retail_value', 'potential_profit', 'margin'));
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

    public function export() {
        return new InventoriesExport();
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
