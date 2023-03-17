<?php

namespace App\Http\Controllers;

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
        return view('inventory_withdrawal_group.show', compact('inventoryWithdrawalGroup'));
    }
}
