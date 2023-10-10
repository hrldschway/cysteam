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

    public function inventoryWithdrawals(Request $request)
	{
        $query = InventoryWithdrawal::query();

		$query->select('id')->selectRaw('description as text');

		if ($request->search) {
			$query->where('description', 'LIKE', '%' . $request->search . '%');
		}

		$query = $query->paginate(5);

        $items = $query->items();

        return response()->json([
            'results' => $items,
            'hasMorePages' => $query->hasMorePages(),
        ]);
	}
}
