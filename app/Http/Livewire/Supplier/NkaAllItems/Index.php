<?php

namespace App\Http\Livewire\Supplier\NkaAllItems;

use App\Traits\CustomWithPagination;
use App\Traits\SupplierReportTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, SupplierReportTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'start' => ['except' => null],
        'end' => ['except' => null]
    ];

    public $search;
    public $supplierId;
    public $start;
    public $end;
    public $orderBy;

    public function mount(Request $request, $supplierId)
    {
        $this->supplierId = $supplierId;
        $this->start = $request->start;
        $this->end = $request->end;
        $this->orderBy = $request->orderBy;
    }

    public function fetchData()
    {
        $allItems = $this->getWithdrawalItems(
            $this->start,
            $this->end,
            $this->supplierId,
            15,
            $this->search,
            $this->orderBy
        );

        $currentPage = $allItems->currentPage();
        $perPage = $allItems->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $allItems->map(function ($allItem, $index) use ($startingNumber) {
            $allItem->number = $startingNumber + $index;
            return $allItem;
        });

        return $allItems;
    }

    public function render()
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $allItems = $this->fetchData();

        return view('livewire.supplier.nka-all-items.index', compact('allItems'));
    }
}
