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

    public function updatingSearchQuery()
    {
      $this->resetPage();
    }

    public function close()
    {
      $this->startDateRange = null;
      $this->endDateRange = null;
    }

    public function confirmCancel($purchaseOrderId)
    {
      return redirect()->route('purchaseOrders.cancel', $purchaseOrderId);
    }

    public function confirm($purchaseOrderId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['purchaseOrderId' => $purchaseOrderId]);
    }

    public function mount()
    {
      $this->purchaseOrderStates = PurchaseOrderState::getValues();

      $this->startDateRange = request()->start;
      $this->endDateRange = request()->end;
    }

    public function render()
    {
      $purchaseOrders = PurchaseOrder::purchaseOrders($this->selectedState, $this->searchQuery)
          ->when($this->startDateRange && $this->endDateRange, function ($query) {
            $query->whereDate('due_date_at', '>=', $this->startDateRange)
            ->whereDate('due_date_at', '<=', $this->endDateRange);
          })
          ->orderByDesc('created_at')->orderBy('state')->paginate();

      return view('livewire.purchase-orders.index', compact('purchaseOrders'));
    }
}
