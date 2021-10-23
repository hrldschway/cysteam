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

    public $selectedState = PurchaseOrderState::IN_PROGRESS;

    public $purchaseOrderStates;

    public $startDateRange;

    public $endDateRange;

    public $selectedTerm;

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

    public function updatedSelectedState()
    {
        $this->resetPage();
    }
    
    public function updatedSelectedTerm()
    {
      $this->resetPage();
    }

    public function mount()
    {
      $this->purchaseOrderStates = PurchaseOrderState::getValues();

      $this->startDateRange = request()->start;
      $this->endDateRange = request()->end;
    }

    public function render()
    {
        $purchaseOrders = PurchaseOrder::when($this->selectedState != 'All', function ($query) {
                $query->where('state', $this->selectedState);
            })->when($this->startDateRange && $this->endDateRange, function ($query) {
                $query->whereDate('due_date_at', '>=', $this->startDateRange)
                ->whereDate('due_date_at', '<=', $this->endDateRange);
            })->when($this->selectedTerm && $this->selectedTerm != 'All', function ($query) {
                $query->where('terms', $this->selectedTerm);
            })->orderByDesc('created_at')->orderBy('state')->paginate();

        $purchaseOrderTerms = PurchaseOrder::select('terms')->groupBy('terms')->get();

        $terms = [];
        foreach ($purchaseOrderTerms as $purchaseOrderTerm) {
            $terms[] = $purchaseOrderTerm->terms;
        }

        return view('livewire.purchase-orders.index', compact('purchaseOrders', 'terms'));
    }
}
