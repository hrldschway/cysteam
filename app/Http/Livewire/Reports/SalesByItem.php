<?php

namespace App\Http\Livewire\Reports;

use App\Models\CartItem;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class SalesByItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedSalesperson = 'All';
    
    public $filter;

    public $startDate;

    public $endDate;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->filter = request()->filter;
        $this->startDate = request()->start ? request()->start : date('Y-m-d');
        $this->endDate = request()->end ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $salespersons = User::all()->except(1);

        $totalCartItems = CartItem::selectRaw("
                sum(quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                count(distinct(item_id)) as items");
        
        $totalCartItems = filterByDate($totalCartItems)->first();

        $cartItems = CartItem::with('item')
            ->select('item_id as item_id')
            ->selectRaw("sum(quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                sum(discount) as item_discount,
                avg(price) as price,
                avg(cost) as cost
            ")->whereHas('item', function($query)  {
                $query->where('items.name', 'LIKE', '%' . $this->search . '%');
            })->when($this->selectedSalesperson != 'All', function ($query) {
                $query->whereHas('cart', function ($query) {
                    $query->whereHas('salesman', function ($query) {
                        $query->where('name', $this->selectedSalesperson);
                    });
                });
            })->whereDate('receipt_date' , '>=', $this->startDate)
            ->whereDate('receipt_date' , '<=', $this->endDate)
            ->groupBy('item_id')->orderByDesc('quantity')->paginate();

        return view('livewire.reports.sales-by-item', compact('cartItems', 'totalCartItems', 'salespersons'));
    }
}
