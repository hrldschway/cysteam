<?php

namespace App\Http\Livewire\Items;

use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Modifiers extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $itemId;

    public $search;

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);

        $modifiers = $item->modifiers()->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->paginate();

        return view('livewire.items.modifiers', compact('item', 'modifiers'));
    }
}
