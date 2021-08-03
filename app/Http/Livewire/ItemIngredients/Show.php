<?php

namespace App\Http\Livewire\ItemIngredients;

use App\Models\Item;
use App\Models\ItemIngredient;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    public $search;
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);

        $itemIngredients = ItemIngredient::where('item_id', $item->id)
                            ->when($this->search, function ($query) {
                                $query->whereHas('ingredient', function ($query) {
                                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                                });
                            })->paginate(15, ['*'], 'ingredients_page');

        return view('livewire.item-ingredients.show', compact('item', 'itemIngredients'));
    }
}
