<?php

namespace App\Http\Livewire\InventoryCountDiscrepancies;

use App\Models\InventoryCountDiscrepancy;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $inventoryCountDiscrepancies = InventoryCountDiscrepancy::all();

        return view('livewire.inventory-count-discrepancies.index', compact('inventoryCountDiscrepancies'));
    }
}
