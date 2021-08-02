<?php

namespace App\Http\Livewire\ItemIngredients;

use App\Models\ItemIngredient;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $itemIngredients = ItemIngredient::join('items', 'items.id', '=', 'item_ingredients.item_id')
                                ->select('item_id', 'items.name')
                                ->where(function ($query) {
                                    $query->where('items.name', 'LIKE', '%' . $this->search . '%');
                                })
                                ->groupBy('item_id', 'items.name')
                                ->orderBy('items.name')->paginate();

        return view('livewire.item-ingredients.index', compact('itemIngredients'));
    }
}
