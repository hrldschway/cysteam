<?php

namespace App\Http\Livewire\Supplier\AllItems;

use App\Traits\SupplierReportTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    use SupplierReportTrait;

    protected $queryString = [
        'filter' => ['except' => null],
        'start' => ['except' => null],
        'end' => ['except' => null],
        'orderBy' => ['except' => null]
    ];

    public $filter;
    public $start;
    public $end;
    public $orderBy;

    public function mount(Request $request)
    {
        $this->filter = $request->filter;
        $this->start = $request->start;
        $this->end = $request->end;
        $this->orderBy = $request->orderBy;
    }

    public function render(Request $request)
    {
        $request['start'] = $this->start;
        $request['end'] = $this->end;

        $allItems = $this->popularItems($request, Auth::user()->id)->orderBy('quantity', $this->orderBy)->get();
        $allItems->map(function ($allItem, $index) {
            $allItem->number = $index + 1;
            return $allItem;
        });

        return view('livewire.supplier.all-items.index', compact('allItems'));
    }
}
