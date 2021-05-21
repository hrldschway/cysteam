<?php

namespace App\Http\Livewire\SubInventories;

use App\Models\SubInventory;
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

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $subInventories = SubInventory::searchSubInventories($this->search)
            ->orderBy('name')->paginate();

        return view('livewire.sub-inventories.index', compact('subInventories'));
    }
}
