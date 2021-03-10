<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\Inventory;
use App\Models\ReceiptEntry;
use App\Models\GeneralInventory;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $endingInventories = GeneralInventory::select('item_id')
            ->selectRaw("SUM(CASE WHEN source_type = 'App\\\Models\\\ReceiptEntry' 
                THEN TRIM(debit)+0 ELSE 0 end) AS purchase")
            ->selectRaw("SUM(CASE WHEN source_type = 'App\\\Models\\\Inventory' 
                THEN TRIM(debit)+0 ELSE 0 end) AS beginning_inventory")
            ->selectRaw("SUM(CASE WHEN source_type = 'App\\\Models\\\Refund' 
                THEN TRIM(debit)+0 ELSE 0 end) AS sales_return")
            ->selectRaw("SUM(CASE WHEN source_type = 'App\\\Models\\\CartItem' 
                THEN TRIM(credit)+0 ELSE 0 end) AS items_sold")
            ->selectRaw("SUM(CASE WHEN source_type = 'App\\\Models\\\InventoryAdjustment' 
                THEN TRIM(credit)+0 ELSE 0 end) AS inventory_adjustment")
            ->groupBy('item_id')->paginate();

        return view('livewire.ending-inventories.index', compact('endingInventories'));
    }
}
