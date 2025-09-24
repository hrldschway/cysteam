<?php

namespace App\Http\Livewire\PurchaseRequestItems;

use App\Models\PurchaseRequestItem;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;
    public $purchaseRequest;
    public $selectedSupplier = 'All';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deletePurchaseRequestItem'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($purchaseRequestId)
    {
        $this->purchaseRequest = PurchaseRequest::find($purchaseRequestId);
    }

    public function delete(PurchaseRequestItem $purchaseRequestItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Purchase Request Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePurchaseRequestItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['purchaseRequestItem' => $purchaseRequestItem->id]
        ]);
    }

    public function deletePurchaseRequestItem($data)
    {
        if ($purchaseRequestItem = PurchaseRequestItem::find(Arr::get($data, 'data.purchaseRequestItem'))) {
            $purchaseRequestItem->delete();

            $this->emitTo('purchase-requests.details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase request item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $purchaseRequestItems = $this->purchaseRequest->purchaseRequestItems($this->search)
            ->with([
                'item', 
                'item.brand', 
                'supplier', 
                'sizes'
            ])
            ->when($this->selectedSupplier != 'All', function($query) {
                $query->where('supplier_id', $this->selectedSupplier);
            })->paginate();

        $supplierIds = $this->purchaseRequest->purchaseRequestItems->pluck('supplier_id');
        
        $suppliers = Supplier::whereIn('id', $supplierIds)->get();

        return view('livewire.purchase-request-items.index', 
            compact('purchaseRequestItems', 'suppliers'));
    }
}
