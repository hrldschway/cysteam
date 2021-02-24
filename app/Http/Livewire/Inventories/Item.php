<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Item;
use App\Models\Warehouse;
use Livewire\Component;
use Livewire\Pagination;

class Item extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search',
        'selectedWarehouse',
    ];

    public $item;

    public $search;

    public $warehouses;

    public $selectedWarehouse;

    public function mount($item)
    {
        $this->item = Item::find($item);
        $this->warehouses = Warehouse::whereHas('inventories')->get();
    }

    public function render()
    {
        dd($this->item);
        $inventories = $this->item->inventories()
            ->relatedInventoriesOfItem($this->search)
            ->paginate();

        return view('livewire.inventories.item', compact('inventories'));
    }
}
