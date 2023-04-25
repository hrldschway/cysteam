<?php

namespace App\Http\Livewire\Item;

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
    public $startDateRange, $endDateRange;

    public function mount($itemId, Request $request)
    {
        $this->itemId = $itemId;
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
            null,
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

        return view('livewire.item.total-customers-placement', 
            compact('customers', 'itemName'));
    }
}
