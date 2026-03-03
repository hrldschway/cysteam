<?php

namespace App\Http\Livewire\Items;

use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = Item::when($this->search, function($query) {
                $query->searchItems($this->search);
            })->where('is_active', true)->orderBy('name')->paginate();

        return view('livewire.items.index', compact('items'));
    }
}
