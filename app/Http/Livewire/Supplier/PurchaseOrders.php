<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\PurchaseOrderState;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseOrders extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public $selectedState;

    public $purchaseOrderStates;

    public $supplierId;

    public function updatingSearchQuery()
    {
        $this->resetPage();
    }

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
        $this->purchaseOrderStates = PurchaseOrderState::getValues();
    }

    public function render()
    {
        $supplier = Supplier::find($this->supplierId);

        $purchaseOrders = $supplier->purchaseOrders()->purchaseOrders($this->selectedState, $this->searchQuery)
            ->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.supplier.purchase-orders', compact('purchaseOrders'));
    }
}
