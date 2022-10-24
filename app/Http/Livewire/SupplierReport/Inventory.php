<?php

namespace App\Http\Livewire\SupplierReport;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class Inventory extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;

    public $supplierId;

    public function updateSearch()
    {
        $this->resetPage();
    }
    
    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    public function render()
    {
        $supplier = Supplier::find($this->supplierId);

        $inventories = $supplier->

        return view('livewire.supplier-report.inventory', compact('inventories'));
    }
}
