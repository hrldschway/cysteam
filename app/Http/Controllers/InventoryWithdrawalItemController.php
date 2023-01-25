<?php

namespace App\Http\Controllers;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use Illuminate\Http\Request;

class InventoryWithdrawalItemController extends Controller
{
    public function create(InventoryWithdrawal $inventoryWithdrawal)
    {
        return view('inventory_withdrawal_item.create', compact('inventoryWithdrawal'));
    }

    public function edit(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        return view('inventory_withdrawal_item.edit', compact('inventoryWithdrawal', 'inventoryWithdrawalItem'));
    }

    public function destroy(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        $inventoryWithdrawalItem->sizes()->detach();
        $inventoryWithdrawalItem->delete();

        $inventoryWithdrawal->total_amount = $inventoryWithdrawal->inventoryWithdrawalItems->sum('amount');
        $inventoryWithdrawal->total_sales = $inventoryWithdrawal->inventoryWithdrawalItems->sum('sales');
        $inventoryWithdrawal->save();

        return redirect()->route('inventoryWithdrawals.show', $inventoryWithdrawal->id)->withStatus('Inventory Withdrawal Item was deleted!');
    }
}
