<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Services\CartItemInventoryService;
use App\Traits\AttachTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ItemDetails extends Component
{
    use LivewireAlert;

    public $item;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($itemId)
    {
        $this->item = Item::withTrashed()->findOrFail($itemId);
    }

    public function render()
    {
        $itemInsights = [];
        if ($this->item->id) {
            $itemInsights = (new CartItemInventoryService())->itemInsights($this->item->id);
        }

        return view('livewire.item.item-details', compact('itemInsights'));
    }
}
