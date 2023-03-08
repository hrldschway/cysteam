<?php

namespace App\Http\Livewire\Reports;

use App\Enums\CartItemState;
use App\Enums\CartState;
use App\Models\CartItem;
use App\Models\Salesperson;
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

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedSalesperson' => ['except' => 'All']
    ];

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
        $salespersons = Salesperson::all();

        $totalCartItems = CartItem::selectRaw("
                sum(quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                count(distinct(item_id)) as items")
                ->where('state', CartItemState::COMPLETED)
                    ->whereHas('cart', function ($query) {
                        $query->where('state', CartState::COMPLETED);
                    })->when($this->selectedSalesperson != 'All', function ($query) {
                        $query->whereHas('cart', function ($query) {
                            $query->where('salesperson_id', $this->selectedSalesperson);
                        });
                    })->whereDate('receipt_date' , '>=', $this->startDate)
                        ->whereDate('receipt_date' , '<=', $this->endDate);
        
        $totalCartItems = filterByDate($totalCartItems)->first();

        $cartItems = CartItem::with('item')
            ->select('item_id as item_id')
            ->selectRaw("sum(quantity) as quantity, 
                sum(cost_of_sales) as cost_of_sales, 
                sum(gross_profit) as gross_profit, 
                sum(discount) as item_discount,
                avg(price) as price,
                avg(cost) as cost
            ")->where('state', CartItemState::COMPLETED)
                ->whereHas('cart', function ($query) {
                    $query->where('state', CartState::COMPLETED);
                })->whereHas('item', function($query)  {
                    $query->where('items.name', 'LIKE', '%' . $this->search . '%');
                })->when($this->selectedSalesperson != 'All', function ($query) {
                    $query->whereHas('cart', function ($query) {
                        $query->where('salesperson_id', $this->selectedSalesperson);
                    });
                })->whereDate('receipt_date' , '>=', $this->startDate)
                    ->whereDate('receipt_date' , '<=', $this->endDate)
                        ->groupBy('item_id')->orderByDesc('quantity')->paginate();

        return view('livewire.reports.sales-by-item', compact('cartItems', 'totalCartItems', 'salespersons'));
    }
}
