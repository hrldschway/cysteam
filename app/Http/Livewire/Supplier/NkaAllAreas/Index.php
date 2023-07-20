<?php

namespace App\Http\Livewire\Supplier\NkaAllAreas;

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
        $municipalities = $this->getTotalAmountByMunicipality(
            $this->start,
            $this->end,
            $this->supplierId,
            15,
            $this->search,
            'desc'
        );

        return $municipalities;
    }

    public function render(Request $request)
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $municipalities = $this->fetchData();

        return view('livewire.supplier.nka-all-areas.index', compact('municipalities'));
    }
}
