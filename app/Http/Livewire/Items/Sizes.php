<?php

namespace App\Http\Livewire\Items;

use App\Models\Item;
use App\Models\Size;
use Livewire\Component;
use Livewire\WithPagination;

class Sizes extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $itemId;

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = Item::find($this->itemId);

        $sizes = $item->sizes()->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->paginate();

        return view('livewire.items.sizes', compact('item', 'sizes'));
    }
}
