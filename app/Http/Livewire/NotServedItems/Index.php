<?php

namespace App\Http\Livewire\NotServedItems;

use App\Models\NotServedItem;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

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
        $notServedItems = NotServedItem::searchNotServedItems($this->search)->latest()->paginate();

        return view('livewire.not-served-items.index', compact('notServedItems'));
    }
}
