<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedState' => ['except' => 'All'],
        'selectedSupplier' => ['except' => 'All'],
        'selectedTerm' => ['except' => 'All'],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null]
    ];

    public $search;
    public $selectedState;
    public $selectedSupplier = 'All';
    public $purchaseOrderStates;
    public $startDateRange;
    public $endDateRange;
    public $selectedTerm;
    
    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'cancelPurchaseOrder',
            'retrievePurchaseOrder'
        ];
    }

    protected function getPurchaseOrderQuery()
    {
        $purchaseOrders = PurchaseOrder::searchPurchaseOrders($this->search)
            ->when($this->selectedSupplier != 'All', function ($query) {
                $query->where('supplier_id', $this->selectedSupplier);
            });

        if (in_array($this->selectedState, PurchaseOrderState::getValues())) {
            $purchaseOrders = $purchaseOrders->where('state', $this->selectedState);
        }

        if (checkIfValidDate($this->startDateRange) && checkIfValidDate($this->endDateRange)) {
            $purchaseOrders = $purchaseOrders->whereDate('due_date_at', '>=', $this->startDateRange)
                ->whereDate('due_date_at', '<=', $this->endDateRange);
        }
        if (PurchaseOrder::where('terms', $this->selectedTerm)->exists()) {
            $purchaseOrders = $purchaseOrders->where('terms', $this->selectedTerm);
        }
        
        return $purchaseOrders->orderByDesc('created_at')->orderBy('state');
    }

    protected function getPaginatedPurchaseOrders()
    {
        $purchaseOrders = $this->getPurchaseOrderQuery();
        return $purchaseOrders->paginate();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function close()
    {
        $this->startDateRange = null;
        $this->endDateRange = null;
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Cancel Purchase Order',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'cancelPurchaseOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['purchaseOrder' => $purchaseOrder->id]
        ]);
    }

    public function cancelPurchaseOrder($data)
    {
        if ($purchaseOrder = PurchaseOrder::find(Arr::get($data, 'data.purchaseOrder'))) {
            
            if ($purchaseOrder->state != PurchaseOrderState::COMPLETED) {
                $purchaseOrder->state = PurchaseOrderState::CANCELLED;
                $purchaseOrder->save();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase order has been cancelled.',
            ]);
        }
    }

    public function retrieve(PurchaseOrder $purchaseOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Retrieve Purchase Order',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'retrievePurchaseOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'cancelButtonText' => 'Close',
            'reverseButtons' => true,
            'data' => ['purchaseOrder' => $purchaseOrder->id]
        ]);
    }

    public function retrievePurchaseOrder($data)
    {
        if ($purchaseOrder = PurchaseOrder::find(Arr::get($data, 'data.purchaseOrder'))) {
            
            if ($purchaseOrder->state == PurchaseOrderState::CANCELLED) {
                $purchaseOrder->state = PurchaseOrderState::IN_PROGRESS;
                $purchaseOrder->save();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase order was successfully retrieved.',
            ]);
        }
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
        $this->selectedState = in_array(request()->selectedState, PurchaseOrderState::getValues())
        ? request()->selectedState : 'All';
        $this->startDateRange = request()->start;
        $this->endDateRange = request()->end;
    }

    public function render()
    {
        $purchaseOrders = $this->getPaginatedPurchaseOrders();

        $terms = PurchaseOrder::select('terms')->orderBy('terms')->distinct()->pluck('terms')->toArray();

        return view('livewire.purchase-orders.index', compact('purchaseOrders', 'terms'));
    }
}
