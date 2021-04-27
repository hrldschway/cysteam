<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use Livewire\Component;

class Index extends Component
{
    public $search;

    public function render()
    {
        $items = Item::searchItems($this->search)->orderBy('name')->paginate(15);

        return view('livewire.item.index', compact('items'));
    }
}
