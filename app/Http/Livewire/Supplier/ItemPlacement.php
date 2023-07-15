<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Traits\CustomWithPagination;
use App\Traits\ItemSalesTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class ItemPlacement extends Component
{
    use CustomWithPagination, ItemSalesTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
        'selectedCustomerCategory' => ['except' => 'All']
    ];

    public $search;
    public $request;
    public $isLoading = false;
    public $supplierId;
    public $startDateRange, $endDateRange;
    public $selectedCustomerCategory = 'All';
    public $totalCustomers;

    public function mount(Request $request, $supplierId)
    {
        $this->supplierId = $supplierId;
        $this->startDateRange = $request->start;
        $this->endDateRange = $request->end;
        $this->totalCustomers = Customer::count();
    }

    public function updatedSelectedCustomerCategory($value)
    {
        $customerCategory = CustomerCategory::find($value);
        if ($customerCategory) {
            $this->totalCustomers = $customerCategory->customers->count();
        }
        if ($value == 'All') {
            $this->totalCustomers = Customer::count();
        }
    }

    public function fetchData()
    {
        $this->isLoading = true;
        $results = $this->getItemPlacement(
            $this->startDateRange,
            $this->endDateRange,
            null,
            $this->supplierId,
            $this->search,
            50,
            $this->selectedCustomerCategory
        );
        $this->isLoading = false;
        
        return $results;
    }

    public function render()
    {
        $items = $this->fetchData();

        return view('livewire.supplier.item-placement', compact('items'));
    }
}
