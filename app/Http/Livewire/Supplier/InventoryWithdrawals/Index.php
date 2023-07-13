<?php

namespace App\Http\Livewire\Supplier\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use App\Traits\CustomWithPagination;
use Illuminate\Http\Request;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $supplierId;
    public $start;
    public $end;

    public function mount(Request $request, $supplierId)
    {
        $this->supplierId = $supplierId;
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function fetchData()
    {
        $inventoryWithdrawals = InventoryWithdrawal::when($this->search, function ($query) {
            $query->whereHas('employee', function ($query) {
                $query->searchEmployees($this->search);
            })->orWhereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->when($this->start && $this->end, function ($query) {
            $query->whereBetween('date', [$this->start, $this->end]);
        })->whereHas('supplier', function ($query) {
            $query->where('id', $this->supplierId);
        })->orderByDesc('id')->paginate();

        return $inventoryWithdrawals;
    }

    public function render()
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $inventoryWithdrawals = $this->fetchData();

        return view('livewire.supplier.inventory-withdrawals.index', compact('inventoryWithdrawals'));
    }
}
