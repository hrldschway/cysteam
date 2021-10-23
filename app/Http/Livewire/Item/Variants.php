<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemVariant;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Variants extends Component
{
    public Item $item;

    public $search;

    public function mount($itemId = null) {
        $this->item = Item::firstOrNew(['id' => $itemId]);
    }

    public function render()
    {
        $itemVariants = ItemVariant::where('item_id', $this->item->id)
            ->when($this->search, function($query) {
                $query->where('variants.name', 'LIKE', '%' . $this->search . '%');
            })->with('variant')->paginate();

        return view('livewire.item.variants', compact('itemVariants'));
    }
}
