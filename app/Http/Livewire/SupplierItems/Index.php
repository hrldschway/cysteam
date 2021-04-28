<?php

namespace App\Http\Livewire\SupplierItems;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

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

    public function render(Supplier $supplier)
    {
        $supplier = Supplier::find($this->supplierId);

        $supplierItems = $supplier->supplierItems($this->search)->latest()->paginate(15);

        return view('livewire.supplier-items.index', compact('supplier', 'supplierItems'));
    }
}
