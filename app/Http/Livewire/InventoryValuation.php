<?php

namespace App\Http\Livewire;

use App\Enums\ItemType;
use App\Models\Item;
use App\Models\Inventory;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryValuation extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

     protected $queryString = [
        'search' => ['except' => ''],
        'sort' => ['except' => 'All']
    ];

    public $search;

    public $marginStatus;

    public $sort = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->where('item_type', ItemType::GOODS)
        ->where('name', 'LIKE', '%' . $this->search . '%')
        ->get();

        if ($this->sort != 'All')
        {
            if ($this->sort == 'asc') {
                $items = $items->sortBy(function($value) {
                    return $value->getMarginAttribute();
                });
            } elseif ($this->sort == 'desc') {
                $items = $items->sortByDesc(function($value) {
                    return $value->getMarginAttribute();
                });
            }
        }


        
        $filtered = $items->filter(function($value) {
            if($this->marginStatus == 'positive') {
                return $value->margin > 0;
            } elseif($this->marginStatus == 'negative') {
                return $value->margin < 0;
            } elseif($this->marginStatus == 'zero') {
                return $value->margin == 0;
            } else {
                return true;
            }
        });

        $items = collect($filtered->all())->paginate(15);

        $inventories = Inventory::where('quantity', '>', 0)->get();

        return view('livewire.inventory-valuation', compact('items', 'inventories'));
    }
}
