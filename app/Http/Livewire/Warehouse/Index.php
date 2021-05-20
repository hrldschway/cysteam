<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function confirmDelete($warehouseId)
    {
        session()->flash('status', 'Warehouse was deleted!');

        Warehouse::find($warehouseId)->delete();
    }

    public function confirm($warehouseId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['warehouseId' => $warehouseId]);
    }
    
    public function render()
    {
        $warehouses = Warehouse::searchWarehouses($this->search)->latest()->paginate(15);

        return view('livewire.warehouse.index', compact('warehouses'));
    }
}
