<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryWithdrawalItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $inventoryWithdrawalId;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($inventoryWithdrawalId)
    {
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;
    }

    public function render()
    {
        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems()
                                    ->when($this->search, function ($query) {
                                        $query->whereHas('item', function ($query) {
                                            $query->searchItems($this->search);
                                        });
                                    })->paginate();

        return view('livewire.inventory-withdrawals.inventory-withdrawal-item', compact('inventoryWithdrawal', 'inventoryWithdrawalItems'));
    }
}
