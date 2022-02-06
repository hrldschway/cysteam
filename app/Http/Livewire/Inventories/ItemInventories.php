<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Item;
use App\Models\Inventory;
use Livewire\Component;
use Livewire\WithPagination;

class ItemInventories extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'none'],
    ];

    public $itemId;
    public $search;

    public $sortBy = 'none';
    public $selectedCostFilter = 'All';

    public function getInventories($item)
    {
        $inventories = $item->inventories()->relatedInventoriesOfItem($this->search, $this->sortBy);

        if ($this->selectedCostFilter != 'All') {
            $inventories->where('purchase_price', 0);
        }

        return $inventories->paginate();
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);
        $inventories = $this->getInventories($item);

        return view('livewire.inventories.item-inventories', compact('item', 'inventories'));
    }
}
