<?php

namespace App\Http\Controllers;

use App\Enums\AdjustmentType;
use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Http\Requests\InventoryAdjustmentRequest;
use App\Models\Item;
use App\Models\InventoryAdjustment;
use App\Traits\GeneralInventorable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    use GeneralInventorable;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $inventoryAdjustments = InventoryAdjustment::orderBy('date', 'desc')->searchInventoryAdjustments($request->get('searchInventoryAdjustment'))->paginate(15);

        $inventoryAdjustments->appends(['searchInventoryAdjustment' => $request->get('searchInventoryAdjustment')]);

        return $inventoryAdjustments->isEmpty() ? view('inventory_adjustment.empty') : view('inventory_adjustment.index', compact('inventoryAdjustments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $adjustmentTypes = AdjustmentType::getValues();
        
        $transactionTypes = TransactionType::getValues();

        $items = Item::all('id', 'name');

        return view('inventory_adjustment.create', compact('adjustmentTypes', 'transactionTypes', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryAdjustmentRequest $request)
    {        
        DB::transaction(function() use($request) {
            $inventoryAdjustment = new InventoryAdjustment($request->validated());

            $inventoryAdjustment->date = Carbon::createFromFormat('m/d/Y', $request->date);
    
            $inventoryAdjustment->user_id = auth()->user()->id;
    
            $inventoryAdjustment->save();
    
            if ($inventoryAdjustment->is_subtracted == true) {
                $inventories = $inventoryAdjustment->item->inventories()->oldest()->get();

                $quantity = $inventoryAdjustment->quantity;

                foreach ($inventories as $inventory) {
                    if($quantity > $inventory->quantity) {
                        $quantity -= $inventory->quantity;
                        $inventory->quantity = 0;
                    } else {
                        $inventory->quantity -= $quantity;
                        $quantity = 0;
                    }

                    $inventory->save();

                    if($quantity === 0) {
                        continue;
                    }
                }

                $this->generateGeneralInventory($inventoryAdjustment, GeneralInventoryType::CREDIT());
            }
        });

        return redirect()->route('inventoryAdjustments.index')->withStatus('Inventory Adjustment was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryAdjustment  $inventoryAdjustment
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryAdjustment $inventoryAdjustment)
    {
        return view('inventory_adjustment.show', compact('inventoryAdjustment'));
    }
}
