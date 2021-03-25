<?php

namespace App\Http\Livewire\UnitOfMeasurements;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery = null;

    public function render()
    {
        $unitOfMeasurements = UnitOfMeasurement::when($this->searchQuery, function($query) {

        })->paginate();

        return view('livewire.unit-of-measurements.index', compact('unitOfMeasurements'));
    }
}
