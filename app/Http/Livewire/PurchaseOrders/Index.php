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

    public $startDateRange;

    public $endDateRange;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function close()
    {
      $this->startDateRange = date('Y-m-d');
      $this->endDateRange = date('Y-m-d');
    }

    public function mount()
    {
        $this->purchaseOrderStates = PurchaseOrderState::getValues();

        $this->startDateRange = request()->start ? request()->start : date('Y-m-d');
        $this->endDateRange = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $purchaseOrders = PurchaseOrder::purchaseOrders($this->selectedState, $this->searchQuery)
            ->when($this->startDateRange != date('Y-m-d') && $this->endDateRange != date('Y-m-d'), function ($query) {
              $query->whereDate('due_date_at', '>=', $this->startDateRange)
              ->whereDate('due_date_at', '<=', $this->endDateRange);
            })
            ->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.purchase-orders.index', compact('purchaseOrders'));
    }
}
