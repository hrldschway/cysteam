<?php

namespace App\Http\Controllers;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalGroup;
use Illuminate\Http\Request;

class InventoryWithdrawalGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inventory_withdrawal_group.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InventoryWithdrawalGroup  $inventoryWithdrawalGroup
     * @return \Illuminate\Http\Response
     */
    public function show(InventoryWithdrawalGroup $inventoryWithdrawalGroup)
    {
        $inventoryWithdrawals = $inventoryWithdrawalGroup->inventoryWithdrawals()->paginate(15, ['*'], 'inventory_withdrawals_page');

        return view('inventory_withdrawal_group.show', compact('inventoryWithdrawalGroup', 'inventoryWithdrawals'));
    }

    public function attachInventoryWithdrawalForm(InventoryWithdrawal $inventoryWithdrawal, InventoryWithdrawalGroup $inventoryWithdrawalGroup)
    {
        $inventoryWithdrawals = InventoryWithdrawal::all('id', 'description');

        if ($inventoryWithdrawals->isEmpty()) return redirect()->route('inventoryWithdrawals.create')->withStatus('Create a Inventory Withdrawal first!');
        
        return view('inventory_withdrawal_group.attach_inventory_withdrawal.create', compact('inventoryWithdrawalGroup', 'inventoryWithdrawals'));
    }

    public function attachInventoryWithdrawalStore(Request $request, inventoryWithdrawalGroup $inventoryWithdrawalGroup)
    {
        $inventoryWithdrawalGroup->inventoryWithdrawals()->attach($request['inventory_withdrawal']);

        $inventoryWithdrawalGroup->total_amount = $inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_amount');
        $inventoryWithdrawalGroup->total_sales = $inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_sales');
        $inventoryWithdrawalGroup->save();

        return redirect()->route(($request->submit === 'Add' ? 'inventoryWithdrawalGroups.show' : 'inventoryWithdrawalGroups.attachInventoryWithdrawalForm'), compact('inventoryWithdrawalGroup'))->withStatus('Inventory Withdrawal was attached to the Inventory Withdrawal Group!');
    }

    public function detachInventoryWithdrawal(inventoryWithdrawalGroup $inventoryWithdrawalGroup, InventoryWithdrawal $inventoryWithdrawal)
    {
        $inventoryWithdrawalGroup->inventoryWithdrawals()->detach($inventoryWithdrawal->id);

        $inventoryWithdrawalGroup->total_amount = $inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_amount');
        $inventoryWithdrawalGroup->total_sales = $inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_sales');
        $inventoryWithdrawalGroup->save();

        return redirect()->route('inventoryWithdrawalGroups.show', compact('inventoryWithdrawalGroup'))
            ->withStatus('Inventory Withdrawal was detached to the Inventory Withdrawal Group!');
    }
}
