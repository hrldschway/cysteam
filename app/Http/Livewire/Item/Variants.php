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
        $itemVariants = DB::table('item_variants')
            ->join('variants', 'item_variants.id', '=', 'variants.id')
            ->select('item_variants.*', 'variants.name')
            ->when($this->search, function($query) {
                $query->where('variants.name', 'LIKE', '%' . $this->search . '%');
            })->where('item_variants.item_id', $this->item->id)
            ->paginate();

        return view('livewire.item.variants', compact('itemVariants'));
    }
}
