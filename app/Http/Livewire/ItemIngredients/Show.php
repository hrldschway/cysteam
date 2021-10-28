<?php

namespace App\Http\Livewire\ItemIngredients;

use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $itemId;

    public $itemVariantId;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($itemId, $itemVariantId)
    {
        $this->itemId = $itemId;
        $this->itemVariantId = $itemVariantId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);
        $itemVariant = ItemVariant::find($this->itemVariantId);

        $itemIngredients = ItemIngredient::where('item_variant_id', $itemVariant->id)
            ->when($this->search, function ($query) {
                $query->whereHas('ingredient', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->paginate(15, ['*'], 'ingredients_page');

        return view('livewire.item-ingredients.show', compact('item', 'itemVariant', 'itemIngredients'));
    }
}
