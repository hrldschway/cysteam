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

    public $startDate;

    public $endDate;

    public $filter;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->purchaseOrderStates = PurchaseOrderState::getValues();
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders($this->selectedState, $this->searchQuery)
            ->whereDate('created_at', '>=', $this->startDate)
            ->whereDate('created_at', '<=', $this->endDate)
            ->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.purchase-orders.index', compact('purchaseOrders'));
    }
}
