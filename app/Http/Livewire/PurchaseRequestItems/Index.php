<?php

namespace App\Http\Livewire\PurchaseRequestItems;

use App\Models\PurchaseRequestItem;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use Livewire\WithPagination;
use Livewire\Component;

use function GuzzleHttp\Promise\all;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $purchaseRequestId;

    public $selectedSupplier = 'All';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($purchaseRequestId)
    {
        $this->purchaseRequestId = $purchaseRequestId;
    }

    public function render()
    {
        $purchaseRequest = PurchaseRequest::find($this->purchaseRequestId);

        $purchaseRequestItems = $purchaseRequest->purchaseRequestItems($this->search)    
            ->when($this->selectedSupplier != 'All', function($query) {
                $query->where('supplier_id', $this->selectedSupplier);
            })->paginate();

        $supplierIds = $purchaseRequest->purchaseRequestItems->pluck('supplier_id');
        
        $suppliers = Supplier::whereIn('id', $supplierIds)->get();

        return view('livewire.purchase-request-items.index', compact('purchaseRequest', 'purchaseRequestItems', 'suppliers'));
    }
}
