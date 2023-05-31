<?php

namespace App\Http\Livewire\Salespersons\Analysis;

use App\Models\Salesperson;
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
        'page' => ['except' => 1]
    ];

    public $search;
    public $request;
    public $isLoading = false;
    public $salesperson;
    public $salespersonId;
    public $startDateRange, $endDateRange;

    public function mount(Request $request, $salespersonId)
    {
        $this->salespersonId = $salespersonId;
        $this->salesperson = Salesperson::find($salespersonId);
        $this->startDateRange = $request->start;
        $this->endDateRange = $request->end;
    }

    public function fetchData()
    {
        $this->isLoading = true;
        $results = $this->getItemPlacement(
            $this->startDateRange,
            $this->endDateRange,
            $this->salespersonId,
            null,
            $this->search,
            50
        );
        $this->isLoading = false;
        
        return $results;
    }

    public function render()
    {
        $items = $this->fetchData();

        return view('livewire.salespersons.analysis.item-placement', compact('items'));
    }
}
