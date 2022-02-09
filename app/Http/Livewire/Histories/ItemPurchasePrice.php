<?php

namespace App\Http\Livewire\Histories;

use App\Enums\ItemHistoryType;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class ItemPurchasePrice extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    protected function getItem()
    {
        return Item::find($this->itemId);
    }

    protected function getItemPurchasePriceHistories(Item $item)
    {
        return $item->itemHistories()->where('type', ItemHistoryType::COST)
            ->orderByDesc('created_at')->paginate(10, ['*'], 'itemPurchasePricePage');
    }

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function render()
    {
        $item = $this->getItem();
        $itemPurchasePriceHistories = $this->getItemPurchasePriceHistories($item);
        return view('livewire.histories.item-purchase-price', compact('item', 'itemPurchasePriceHistories'));
    }
}
