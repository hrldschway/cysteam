<?php

namespace App\Http\Livewire\UnitOfMeasurements;

use App\Models\UnitOfMeasurement;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $unitOfMeasurements = UnitOfMeasurement::when($this->search, function($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%');
        })->paginate();

        return view('livewire.unit-of-measurements.index', compact('unitOfMeasurements'));
    }
}
