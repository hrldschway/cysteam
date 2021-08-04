<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryWithdrawalItemRequest;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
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
        $inventoryWithdrawalItem = new InventoryWithdrawalItem($request->validated());
        $inventoryWithdrawalItem->save();
        
        return redirect()->route('inventoryWithdrawals.show', $request->inventory_withdrawal_id)->withStatus('Inventory withdrawal item was created!');
    }

    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawalItem
     * @return \Illuminate\Http\Response
     */
    public function edit(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        $items = Item::whereHas('inventories')->get();

        return view('inventory_withdrawal_item.edit', compact('inventoryWithdrawal', 'inventoryWithdrawalItem', 'items'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InventoryWithdrawal  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function update(InventoryWithdrawalItemRequest $request, InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        $inventoryWithdrawalItem->fill($request->validated())->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal item was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InventoryWithdrawalItem  $inventoryWithdrawal
     * @return \Illuminate\Http\Response
     */
    public function destroy(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        $inventoryWithdrawalItem->delete();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory withdrawal item was deleted!');
    }
}
