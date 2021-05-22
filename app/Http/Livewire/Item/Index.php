<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($itemId)
    {
        session()->flash('status', 'Item was deleted!');

        Item::find($itemId)->delete();
    }

    public function confirm($itemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['itemId' => $itemId]);
    }

    public function render()
    {
        $items = Item::searchItems($this->search)->orderBy('name')->paginate();

        return view('livewire.item.index', compact('items'));
    }
}
