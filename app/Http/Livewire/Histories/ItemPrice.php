<?php

namespace App\Http\Livewire\Histories;

use App\Enums\ItemHistoryType;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class ItemPrice extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    protected function getItem()
    {
        return Item::find($this->itemId);
    }

    protected function getItemPriceHistories(Item $item)
    {
        return $item->itemHistories()->where('type', ItemHistoryType::PRICE)
            ->orderByDesc('created_at')->paginate(5);
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = $this->getItem();
        $itemPriceHistories = $this->getItemPriceHistories($item);
        return view('livewire.histories.item-price', compact('item', 'itemPriceHistories'));
    }
}
