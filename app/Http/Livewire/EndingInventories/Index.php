<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $endingInventories = EndingInventory::searchEndingInventories($this->search)
            ->orderByDesc('requested_at')->paginate();

        return view('livewire.ending-inventories.index', 
            compact('endingInventories'));
    }
}
