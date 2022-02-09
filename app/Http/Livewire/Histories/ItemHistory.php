<?php

namespace App\Http\Livewire\Histories;

use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class ItemHistory extends Component
{
    use WithPagination;

    public $itemId;

    protected function getItem()
    {
        return Item::find($this->itemId);
    }

    protected function getItemHistories(Item $item)
    {
        return $item->itemHistories()->orderByDesc('created_at')->paginate();
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = $this->getItem();
        $itemHistories = $this->getItemHistories($item);

        return view('livewire.histories.item-history', compact('item', 'itemHistories'));
    }
}
