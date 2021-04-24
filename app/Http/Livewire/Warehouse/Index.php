<?php

namespace App\Http\Livewire\Warehouse;

use App\Models\Warehouse;
use Livewire\Component;

class Index extends Component
{
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy'
    ];

    public $search;

    public $sortBy = 'quantity-desc';

    public $sort;

    public $order;

    public function render()
    {

        $warehouses = Warehouse::searchWarehouses($this->search)->latest()->paginate(15);

        return view('livewire.warehouse.index', compact('warehouses'));
    }
}
