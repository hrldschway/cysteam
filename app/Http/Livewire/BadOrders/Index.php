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
        $badOrders = BadOrder::paginate();

        return view('livewire.bad-orders.index', compact('badOrders'));
    }
}
