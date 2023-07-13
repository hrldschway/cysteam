<?php

namespace App\Http\Livewire\Supplier\AllCategories;

use App\Traits\CustomWithPagination;
use App\Traits\SupplierReportTrait;
use Illuminate\Http\Request;
use Livewire\Component;

class Index extends Component
{
    use SupplierReportTrait, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'filter' => ['except' => null],
        'start' => ['except' => null],
        'end' => ['except' => null]

    ];

    public $search;
    public $supplierId;
    public $filter;
    public $start;
    public $end;

    public function mount(Request $request, $supplierId)
    {
        $this->supplierId = $supplierId;
        $this->filter = $request->filter;
        $this->start = $request->start;
        $this->end = $request->end;
    }

    public function fetchData()
    {
        $categories = $this->getSalesByCategory(
            $this->start,
            $this->end,
            $this->supplierId,
            $this->search
        )->paginate(15);

        $currentPage = $categories->currentPage();
        $perPage = $categories->perPage();
        $startingNumber = ($currentPage - 1) * $perPage + 1;
        
        $categories->map(function ($category, $index) use ($startingNumber) {
            $category->number = $startingNumber + $index;
            return $category;
        });

        return $categories;
    }

    public function render(Request $request)
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $categories = $this->fetchData();

        return view('livewire.supplier.all-categories.index', compact('categories'));
    }
}
