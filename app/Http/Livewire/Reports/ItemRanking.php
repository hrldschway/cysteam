<?php

namespace App\Http\Livewire\Reports;

use App\Models\Salesperson;
use App\Traits\ItemSalesTrait;
use Livewire\Component;
use Livewire\WithPagination;

class ItemRanking extends Component
{
    use WithPagination;
    use ItemSalesTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedSalesperson' => ['except' => 'All']
    ];

    
    public $search;
    public $selectedSalesperson = 'All';
    public $filter;
    public $startDate;
    public $endDate;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedSalesperson()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function fetchData()
    {
        return $this->itemRankingBasedOnProfit(
            $this->search, 
            $this->selectedSalesperson,
            $this->startDate, 
            $this->endDate
        );
    }

    public function render()
    {
        $salespersons = Salesperson::whereHas('carts')->get();
        $cartItems = $this->fetchData()->paginate();
        $itemsStatistics = $this->fetchData()->get();

        return view('livewire.reports.item-ranking', 
            compact(
                'salespersons',
                'cartItems', 
                'itemsStatistics'
            ));
    }
}
