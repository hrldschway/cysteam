<?php

namespace App\Http\Livewire\FloatingInventories;

use App\Models\FloatingInventory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        // $itemIngredients = ItemIngredient::join('items', 'items.id', '=', 'item_ingredients.item_id')
        //                         ->select('item_id', 'items.name')
        //                         ->where(function ($query) {
        //                             $query->where('items.name', 'LIKE', '%' . $this->search . '%');
        //                         })
        //                         ->groupBy('item_id', 'items.name')
        //                         ->orderBy('items.name')->paginate();
     
        $floatingInventories = FloatingInventory::paginate();
        
        dd($floatingInventories);

        return view('livewire.floating-inventories.index');
    }
}
