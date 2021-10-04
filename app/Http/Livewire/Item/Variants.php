<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemVariant;
use Livewire\Component;

class Variants extends Component
{
    public Item $item;

    public function mount($itemId = null) {
        $this->item = Item::firstOrNew(['id' => $itemId]);
    }

    public function render()
    {
        $itemVariants = ItemVariant::where('item_id', $this->item->id)->paginate();

        return view('livewire.item.variants', compact('itemVariants'));
    }
}
