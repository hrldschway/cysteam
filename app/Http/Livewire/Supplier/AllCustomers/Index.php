<?php

namespace App\Http\Livewire\Supplier\AllCustomers;

use App\Traits\CustomWithPagination;
use App\Traits\SupplierReportTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    use SupplierReportTrait, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'filter' => ['except' => null],
        'start' => ['except' => null],
        'end' => ['except' => null]
    ];

    public $filter;
    public $start;
    public $end;

    public function mount(Request $request)
    {
        $this->filter = $request->filter;
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function fetchData(Request $request)
    {
        $customers = $this->topCustomers($request, Auth::user()->id)
        ->orderByDesc('total_sales')
        ->paginate(15);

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

        $customers = $this->fetchData($request);

        return view('livewire.supplier.all-customers.index', compact('customers'));
    }
}
