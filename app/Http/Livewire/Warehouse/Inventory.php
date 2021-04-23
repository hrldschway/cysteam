<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Livewire\Component;

class Inventory extends Component
{
    // public $warehouseId;

    public $search;

    public function mount($warehouseId)
    {
        // $this->$warehouseId = $warehouseId;
    }


    public function render(Warehouse $warehouse)
    {
        // $warehouse = Warehouse::find($this->bookingId);

        $inventories = Inventory::searchInventories($this->search)->latest()->paginate(15);

        // $inventories = $warehouse->inventories()->whereHas('item', function($query) {
        //     $query->orderBy('name');
        // })->get();

        return view('livewire.warehouse.inventory', compact('inventories', 'warehouse'));
    }
}
