<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\Supplier;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class SuppliersList extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $isLoading = false;

    public function fetchData()
    {
        $this->isLoading = true;
        $suppliers = Supplier::where('is_principal', 1)
            ->searchSuppliers($this->search)
                ->orderBy('id')->paginate();
        $this->isLoading = false;

        return $suppliers;
    }

    public function render()
    {
        $suppliers = $this->fetchData();

        return view('livewire.inventory-withdrawals.suppliers-list', 
            compact('suppliers'));
    }
}
