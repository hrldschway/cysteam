<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemCounterpart;
use Livewire\Component;
use Livewire\WithPagination;

class ItemCounterparts extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $itemId;

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $item = Item::find($this->itemId);

        $itemCounterparts = $item->itemCounterparts()->searchItemCounterparts($this->search)->latest()->paginate(5);
        
        return view('livewire.item.item-counterparts', compact('itemCounterparts', 'item'));
    }
}
