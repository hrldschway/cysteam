<?php

namespace App\Http\Livewire\InventoryWithdrawalGroups;

use App\Models\InventoryWithdrawalGroup;
use Livewire\Component;

class Details extends Component
{
    public $inventoryWithdrawalGroup;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount($inventoryWithdrawalGroupId)
    {
        $this->inventoryWithdrawalGroup = InventoryWithdrawalGroup::find($inventoryWithdrawalGroupId);
    }

    public function render()
    {
        return view('livewire.inventory-withdrawal-groups.details');
    }
}
