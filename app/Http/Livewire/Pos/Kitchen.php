<?php

namespace App\Http\Livewire\Pos;

use App\Models\Item;
use Livewire\Component;

class Kitchen extends Component
{
    public $search;

    public $selectedItems = [];

    public $selectedItemsQuantity = [];

    public function updatedSelectedItemsQuantity()
    {
        $this->computeTotal();
    }

    // public function mount($basketItems)
    // {
    //     $this->selectedItems = $basketItems;
    // }

    public function render()
    {
        $basketItems = Item::find($this->selectedItems);

        return view('livewire.pos.kitchen', compact('basketItems'));
    }
}
