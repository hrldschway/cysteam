<?php

namespace App\Http\Livewire\SalesReturns\SalesReturnItem;

use App\Models\SalesReturn;
use Livewire\Component;
use Livewire\WithPagination;

class SalesReturnItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $salesReturnId;
    
    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($salesReturnId)
    {
        $this->salesReturnId = $salesReturnId;
    }

    public function render()
    {
        $salesReturn = SalesReturn::find($this->salesReturnId);

        $salesReturnItems = $salesReturn->salesReturnItems()
                            ->whereHas('item', function ($query) {
                                $query->searchItems($this->search);
                            })->paginate();

        return view('livewire.sales-returns.sales-return-item.sales-return-items', compact('salesReturnItems', 'salesReturn'));
    }
}
