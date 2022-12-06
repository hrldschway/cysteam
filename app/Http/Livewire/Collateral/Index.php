<?php

namespace App\Http\Livewire\Collateral;

use App\Models\Collateral;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $collaterals = Collateral::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->latest()->paginate(15);

        return view('livewire.collateral.index', compact('collaterals'));
    }
}
