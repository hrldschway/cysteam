<?php

namespace App\Http\Livewire\ItemIngredients;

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
        $itemIngredients = ItemIngredient::where('item_id', $this->itemId)
                            ->when($this->search, function ($query) {
                                $query->whereHas('ingredient', function ($query) {
                                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                                });
                            })->paginate();

        return view('livewire.item-ingredients.show', compact('itemIngredients'));
    }
}
