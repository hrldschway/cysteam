<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait InventoryWithdrawalTrait
{
    public function getSupplierInvetoryWithdrawals($supplierId = null, $startDateRange = null, $endDateRange = null, $search, $perPage = null)
    {
        $query = DB::table('inventory_withdrawal_items')
            ->join('inventory_withdrawals', 'inventory_withdrawals.id', '=', 'inventory_withdrawal_items.inventory_withdrawal_id')
            ->join('items', 'items.id', '=', 'inventory_withdrawal_items.item_id')
            ->select('items.id', 'items.name', DB::raw('SUM(inventory_withdrawal_items.quantity) AS quantity'), DB::raw('SUM(inventory_withdrawal_items.cost) AS cost'))
            ->where('inventory_withdrawals.is_submitted', '=', 1);
    
        if (!is_null($supplierId)) {
            $query->where('inventory_withdrawals.supplier_id', '=', $supplierId);
        }
    
        if (!is_null($startDateRange)) {
            $query->whereDate('inventory_withdrawals.date', '>=', $startDateRange);
        }
    
        if (!is_null($endDateRange)) {
            $query->whereDate('inventory_withdrawals.date', '<=', $endDateRange);
        }

        if (!is_null($search)) {
            $query->where('items.name', 'LIKE', '%' . $search . '%');
        }
    
        $query->groupBy('items.id', 'items.name');

        if(!is_null($perPage)) {
            return $query->paginate($perPage);
        }
    
        return $query->get();
    }
}

