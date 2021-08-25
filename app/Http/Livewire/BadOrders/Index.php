<?php

namespace App\Http\Livewire\BadOrders;

use App\Models\BadOrder;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $badOrders = BadOrder::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->paginate();


        return view('livewire.bad-orders.index', compact('badOrders'));
    }
}
