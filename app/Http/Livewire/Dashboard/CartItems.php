<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\CartItem;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class CartItems extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $startDate;

    public $endDate;

    public $selectedFilter = 'All';

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount($start = null, $end = null)
    {
        $this->startDate = $start != null ? $start : date('Y-m-d');
        $this->endDate = $end != null ? request()->end : date('Y-m-d');
    }

    public function render()
    {
        $cartItems = CartItem::whereDate('receipt_date', '>=', $this->startDate)
                ->whereDate('receipt_date', '<=', $this->endDate)
                ->when($this->search, function ($query) {
                    $query->whereHas('cart', function ($query) {
                        $query->where('reference_number', 'LIKE', '%' . $this->search . '%')
                            ->orWhereHas('salesman', function ($query) {
                                $query->where('name', 'LIKE', '%' . $this->search . '%');
                            });
                    })->orWhereHas('item', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
                })->when($this->selectedFilter == 'cost_greater_than_price', function($query){
                    $query->whereColumn('cost', '>', 'price');
                })->when($this->selectedFilter == 'cost_equal_to_price', function($query){
                    $query->whereColumn('cost', '=' ,'price');
                })->when($this->selectedFilter == 'zero_cost', function($query){
                    $query->where('cost', '=', 0);
                })->when($this->selectedFilter == 'zero_price', function($query){
                    $query->where('price', '=', 0);
                })->orderByDesc('id')->paginate();

        return view('livewire.dashboard.cart-items', compact('cartItems'));
    }
}
