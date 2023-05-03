<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use App\Traits\CustomWithPagination;
use App\Traits\InventoryWithdrawalTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class SupplierInventoryWithdrawals extends Component
{
    use CustomWithPagination, InventoryWithdrawalTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'startDateRange' => ['except' => null],
        'endDateRange' => ['except' => null],
    ];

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

        return view('livewire.supplier.supplier-inventory-withdrawals', 
            compact('supplierInventoryWithdrawalItems', 'supplierName'));
    }
}
