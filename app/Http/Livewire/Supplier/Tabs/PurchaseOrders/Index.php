<?php

namespace App\Http\Livewire\Supplier\Tabs\PurchaseOrders;

use App\Models\Supplier;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $supplier;
    public $selectedState;

    protected function getListeners()
    {
        return [
            'searchUpdated' => 'updatedSearch',
            'stateUpdated' => 'updatedSelectedState'
        ];
    }

    public function updatedSearch($search)
    {
        $this->search = $search;
    }

    public function updatedSelectedState($selectedState)
    {
        $this->selectedState = $selectedState;
    }

    public function mount($supplierId, $search)
    {
        $this->supplier = Supplier::find($supplierId);
        $this->search = $search;
    }


    public function render()
    {
        $purchaseOrders = $this->supplier->purchaseOrders()->purchaseOrders($this->selectedState, $this->search)
            ->orderByDesc('created_at')->orderBy('state')->paginate();

        return view('livewire.supplier.tabs.purchase-orders.index', 
            compact('purchaseOrders'));
    }
}
