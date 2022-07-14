<?php

namespace App\Http\Livewire\Item;

use App\Enums\DateFilter;
use App\Models\ItemInventoryMovement as ModelsItemInventoryMovement;
use Livewire\Component;
use Livewire\WithPagination;

class ItemInventoryMovement extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $filterByInterval = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $intervals = DateFilter::getValues();

        $itemInventoryMovements = ModelsItemInventoryMovement::
            searchItemInventoryMovements($this->search)
            ->whereDate('created_at', '>=' , $this->startDate)
            ->whereDate('created_at', '<=' , $this->endDate)
            ->when($this->filterByInterval != 'All', function ($query) {
                $query->where('date_filter', $this->filterByInterval);
            })
            ->latest()->paginate();

        return view('livewire.item.item-inventory-movement', compact('itemInventoryMovements', 'intervals'));
    }
}
