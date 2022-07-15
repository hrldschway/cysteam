<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use Livewire\Component;

class SplitInventoryList extends Component
{
    public $inventoryId;

    public $search;

    protected function getInventory()
    {
        return Inventory::find($this->inventoryId);
    }

    protected function getSplitInventories()
    {
        $inventory = $this->getInventory();
        if ($inventory) {
            $splitInventories = $inventory->splitInventories();
            if ($this->search) {
                $splitInventories = $splitInventories->where(function ($query) {
                    $query->where('purchase_price', 'LIKE', '%' . $this->search . '%')
                        ->orWhere('quantity', 'LIKE', '%' . $this->search . '%');
                });
            }
            return $splitInventories->paginate(5);
        }
        return collect();
    }

    public function mount($inventoryId)
    {
        $this->inventoryId = $inventoryId;
    }

    public function render()
    {
        $sourceInventory = $this->getInventory();
        $splitInventories = $this->getSplitInventories();
        return view('livewire.inventories.split-inventory-list', compact('sourceInventory', 'splitInventories'));
    }
}
