<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Brand;
use App\Models\Inventory;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedBrand',
        'sortBy',
        'page' => ['except' => 1],
    ];

    public $search;

    public $brands;

    public $selectedBrand = 'All';

    public $sortBy = 'quantity-desc';

    public $sort;
    
    public $order;

    public $selectedFilter = 'All';

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->brands = Brand::whereHas('items')->get();
    }

    public function render()
    {
        $selectedBrand = $this->selectedBrand;

        $sortBy = $this->sortBy;

        $arr = explode('-', $sortBy);

        $this->order = $arr[0];

        $this->sort = $arr[1];

        $inventories = Inventory::when($this->order == 'quantity', function ($query) {
            $query->orderBy('quantity', $this->sort);
        })->when($this->order == 'item', function ($query) {
            $query->join('items', 'items.id', '=', 'inventories.item_id')
                ->orderBy('items.name', $this->sort);
        })->inventoriesGroupByItem($this->search)
        ->when($this->selectedBrand != 'All', function($query) use($selectedBrand) {
            $query->whereHas('item', function($query) use($selectedBrand) {
                $query->whereHas('brand', function($query) use($selectedBrand) {
                        $query->whereId($selectedBrand);
                });
            });
        })->when($this->selectedFilter == 'zero-cost', function($query){
            $query->where('purchase_price', '=', 0);
        })->paginate(15);

        return view('livewire.inventories.index', compact('inventories'));
    }
}
