<?php

namespace App\Http\Livewire\EndingInventories;

use App\Models\EndingInventory;
use Livewire\Component;

class Items extends Component
{
    public $endingInventoryId;

    public function mount($endingInventoryId) {
        if(EndingInventory::where('id', $endingInventoryId)->exists()) {
            $this->endingInventoryId = $endingInventoryId;
        } else {
            return redirect()->route('endingInventories.index')->withStatus('Please select a valid ending inventory.');
        }
    }

    public function render()
    {
        $endingInventory = EndingInventory::find($this->endingInventoryId);

        $itemEndingInventories = $endingInventory->itemEndingInventories()->paginate();

        return view('livewire.ending-inventories.items', compact('itemEndingInventories'));
    }
}
