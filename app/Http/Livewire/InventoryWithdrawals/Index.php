<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $inventoryWithdrawals = InventoryWithdrawal::when($this->search, function ($query) {
                                    $query->whereHas('employee', function ($query) {
                                        $query->searchEmployees($this->search);
                                    });
                                })->paginate();

        return view('livewire.inventory-withdrawals.index', compact('inventoryWithdrawals'));
    }
}
