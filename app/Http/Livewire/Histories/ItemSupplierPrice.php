<?php

namespace App\Http\Livewire\Histories;

use App\Enums\ItemHistoryType;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class ItemSupplierPrice extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $itemId;

    protected function getItem()
    {
        return Item::find($this->itemId);
    }

    protected function getItemSupplierPriceHistories(Item $item)
    {
        return $item->itemHistories()->where('type', ItemHistoryType::SUPPLIER)
            ->orderByDesc('created_at')->paginate(10, ['*'], 'itemSupplierPricePage');
    }

    public function render()
    {
        $item = $this->getItem();
        $itemSupplierPriceHistories = $this->getItemSupplierPriceHistories($item);
        return view('livewire.histories.item-supplier-price', compact('item', 'itemSupplierPriceHistories'));
    }
}
