<?php

namespace App\Http\Controllers;

use App\Enums\AdjustmentType;
use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Exports\InventoryAdjustmentExport;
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

        return view('inventory_adjustment.index', compact('inventoryAdjustments'));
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

    public function export(Request $request, $adjustmentType = 'All')
    {
        return new InventoryAdjustmentExport($request, $adjustmentType);
    }
}
