<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public $selectedState;

    public $purchaseOrderStates;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->purchaseOrderStates = PurchaseOrderState::getValues();
    }

    public function render()
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders($this->selectedState, $this->searchQuery)
            ->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.purchase-orders.index', compact('purchaseOrders'));
    }
}
