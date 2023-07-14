<?php

namespace App\Http\Livewire\Supplier\NkaAllCustomers;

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
        'end' => ['except' => null],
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
        $customers = $this->getCustomerSales(
            $this->start,
            $this->end,
            $this->supplierId,
            15,
            $this->search,
            'desc'
        );

        $currentPage = $customers->currentPage();
        $perPage = $customers->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $customers->map(function ($customer, $index) use ($startingNumber) {
            $customer->number = $startingNumber + $index;
            return $customer;
        });

        return $customers;
    }

    public function render(Request $request)
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $customers = $this->fetchData();

        return view('livewire.supplier.nka-all-customers.index', 
            compact('customers'));
    }
}
