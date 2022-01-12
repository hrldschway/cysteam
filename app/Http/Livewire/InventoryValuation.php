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

    public $searchQuery = '';

    public $marginStatus;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function render()
    {
        // $allItems = Item::whereHas('inventories', function ($query) {
        //     return $query->where('quantity', '>', 0);
        // })->get();

        $items = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->where('item_type', ItemType::GOODS)->get();
        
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
