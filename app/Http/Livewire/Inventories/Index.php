<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Brand;
use App\Models\Inventory;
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

    public $sortBy = 'desc';

    public function mount()
    {
        $this->brands = Brand::whereHas('items')->get();
    }

    public function render()
    {
        $selectedBrand = $this->selectedBrand;
        
        $inventories = Inventory::orderBy('quantity', $this->sortBy)
        ->inventoriesGroupByItem($this->search)
        ->when($this->selectedBrand != 'All', function($query) use($selectedBrand) {
            $query->whereHas('item', function($query) use($selectedBrand) {
                $query->whereHas('brand', function($query) use($selectedBrand) {
                    $query->whereId($selectedBrand);
                });
            });
        })->paginate(15);

        return view('livewire.inventories.index', compact('inventories'));
    }
}
