<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithPagination;

class Inventory extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $warehouseId;

    public function mount($warehouseId)
    {
        $this->warehouseId = $warehouseId;
    }

    public function render(Warehouse $warehouse)
    {
        $warehouse = Warehouse::find($this->warehouseId);

        $inventories = $warehouse->inventories($this->search)->latest()->paginate(15);

        return view('livewire.warehouse.inventory', compact('inventories', 'warehouse'));
    }
}
