<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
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
        $item = Item::find($this->itemId);

        $itemVariants = $item->itemVariants()->where('item_id', $item->id)
            ->when($this->search, function($query) {
                $query->whereHas('variant', function ($query) {
                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                });
            })->paginate();

        return view('livewire.item.variants', compact('itemVariants', 'item'));
    }
}
