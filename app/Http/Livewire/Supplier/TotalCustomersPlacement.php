<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Item;
use App\Traits\CustomWithPagination;
use App\Traits\ItemSalesTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class TotalCustomersPlacement extends Component
{
    use CustomWithPagination, ItemSalesTrait;

    protected $paginationTheme = 'bootstrap';

    public $itemId;
    public $search;
    public $isLoading = false;
    public $supplierId;
    public $startDateRange, $endDateRange;

    public function mount($supplierId, $itemId, Request $request)
    {
        $this->itemId = $itemId;
        $this->supplierId = $supplierId;
        $this->startDateRange = $request->start;
        $this->endDateRange = $request->end;
    }

    public function fetchData()
    {
        $this->isLoading = true;
        $results = $this->getCustomersByItemIdAndDate(
            $this->itemId,
            $this->startDateRange,
            $this->endDateRange,
            null,
            $this->supplierId,
            $this->search,
            50
        );
        $this->isLoading = true;

        return $results;
    }

    public function render()
    {
        $customers = $this->fetchData();

        $item = Item::find($this->itemId);
        $itemName = $item->name;

        return view('livewire.supplier.total-customers-placement', 
            compact(
                'customers',
                'itemName'
            )
        );
    }
}
