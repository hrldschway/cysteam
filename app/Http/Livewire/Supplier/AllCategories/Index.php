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

    public function render(Request $request)
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $categories = $this->getSalesByCategory(
            $this->start,
            $this->end,
            $this->supplierId,
            $this->search
        )->paginate();

        return view('livewire.supplier.all-categories.index', compact('categories'));
    }
}
