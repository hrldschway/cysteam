<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\Inventory;
use Livewire\Component;

class InventoryValuation extends Component
{
    protected $paginationTheme = 'bootstrap';

    public $searchQuery = '';

    public $status;

    public function render()
    {
        $allItems = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->get();

        $items = Item::whereHas('inventories', function ($query) {
            return $query->where('quantity', '>', 0);
        })->paginate(15);

        $inventories = Inventory::where('quantity', '>', 0)->get();                        

        
        // $allItems = Item::searchItems($this->searchQuery)
        //     ->when($this->status == 'positive', function($query){
        //         $query->where('margin', '>', 0);
        //     })->when($this->status == 'negative', function($query){
        //         $query->where('margin', '<=', 0);
        //     });

        return view('livewire.inventory-valuation', compact('items', 'inventories', 'allItems'));
    }
}
