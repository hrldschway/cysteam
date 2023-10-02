<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\PurchaseOrderState;
use App\Models\Supplier;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Tabs extends Component
{
    use LivewireAlert;

    protected $queryString = [
        'search' => ['except' => ''],
        'supplierTab' => ['except' => 'supplier-items'],
        'selectedState' => ['except' => 'All'],
        'filterToggle' => ['except' => 'search']
    ];

    public $search;
    public $supplier;
    public $supplierTab = 'supplier-items';
    public $selectedState = 'All';
    public $filterToggle = 'search';

    public function toggleFilter()
    {
        if ($this->filterToggle == 'search') {
            $this->filterToggle = 'state';
            $this->dispatchBrowserEvent('render-state-select');
        } elseif ($this->filterToggle == 'state') {
            $this->filterToggle = 'search';
        }
    }

    public function updatedFilterToggle()
    {
        $this->resetPage();
    }

    public function mount($supplierId)
    {
        $this->supplier = Supplier::find($supplierId);
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'search') {
            $this->emit('searchUpdated', $this->search);
        }

        if ($propertyName == 'selectedState') {
            $this->emit('stateUpdated', $this->selectedState);
        }
    }

    public function changeTabDisplay($value)
    {
        $this->supplierTab = $value;
    }

    public function render()
    {
        $purchaseOrderStates = PurchaseOrderState::getValues();

        return view('livewire.supplier.tabs', 
            compact(
                'purchaseOrderStates'
            )
        );
    }
}
