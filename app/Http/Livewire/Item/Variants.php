<?php

namespace App\Http\Livewire\Item;

use App\Models\ItemVariant;
use Livewire\Component;

class Variants extends Component
{
    public $itemId;

    public $search;

    public function mount($itemId = null) {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $itemVariants = ItemVariant::where('item_id', $this->itemId)
            ->when($this->search, function($query) {
                $query->where('variants.name', 'LIKE', '%' . $this->search . '%');
            })->with('variant')->paginate();

        return view('livewire.item.variants', compact('itemVariants'));
    }
}
