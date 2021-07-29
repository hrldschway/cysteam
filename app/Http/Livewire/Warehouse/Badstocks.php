<?php

namespace App\Http\Livewire\Warehouse;

use App\Enums\AdjustmentType;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Badstocks extends Component
{
    public $warehouseId;
    
    public function mount($warehouseId)
    {
        $this->warehouseId = $warehouseId;
    }

    public function render()
    {
        $warehouse = Warehouse::find($this->warehouseId);

        $badStocks = DB::table('inventory_adjustments')
                        ->selectRaw('items.name, sum(inventory_adjustments.quantity) as quantity')
                        ->join('items', 'items.id', '=', 'inventory_adjustments.item_id')
                        ->join('inventories', 'inventories.item_id', '=', 'items.id')
                        ->where('inventories.warehouse_id', $warehouse->id)
                        ->where('inventory_adjustments.adjustment_type', AdjustmentType::BADSTOCK)
                        ->groupBy('items.name')
                        ->get();
        
        return view('livewire.warehouse.badstocks', compact('warehouse', 'badStocks'));
    }
}
