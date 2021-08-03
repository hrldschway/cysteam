<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryWithdrawalItemRequest;
use App\Models\InventoryWithdrawal;
use App\Models\Item;
use App\Traits\InventoryWithdrawalItemTrait;
use Illuminate\Http\Request;

class InventoryWithdrawalItemController extends Controller
{
    use InventoryWithdrawalItemTrait;

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(InventoryWithdrawal $inventoryWithdrawal)
    {
        $items = Item::whereHas('inventories')->get();

        return view('inventory_withdrawal_item.create', compact('inventoryWithdrawal', 'items'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InventoryWithdrawalItemRequest $request)
    {
        $response = json_decode($this->withdrawItem($request)->content(), true);
        
        return redirect()->route('inventoryWithdrawals.show', $request->inventory_withdrawal_id)->with($response['type'], $response['message']);
    }
}
