<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\Supplier;
use App\Traits\CustomWithPagination;
use App\Traits\InventoryWithdrawalTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class SupplierInventoryWithdrawals extends Component
{
    use CustomWithPagination, InventoryWithdrawalTrait;

    public $search;
    public $supplierId;
    public $isLoading = false;
    public $startDateRange, $endDateRange;

    public function mount($supplierId, Request $request)
    {
        $this->supplierId = $supplierId;
        $this->startDateRange = $request->start;
        $this->endDateRange = $request->end;
    }

    public function fetchData()
    {
        $this->isLoading = true;
        $result = $this->getSupplierInvetoryWithdrawals(
            $this->supplierId,
            $this->startDateRange,
            $this->endDateRange,
            $this->search,
            15
        );
        $this->isLoading = false;

        return $result;
    }

    public function render()
    {
        $supplierInventoryWithdrawalItems = $this->fetchData();

        $supplier = Supplier::find($this->supplierId);
        $supplierName = $supplier->name;

        return view('livewire.inventory-withdrawals.supplier-inventory-withdrawals', 
            compact('supplierInventoryWithdrawalItems', 'supplierName'));
    }
}
