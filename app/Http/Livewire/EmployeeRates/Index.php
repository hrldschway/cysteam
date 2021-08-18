<?php

namespace App\Http\Livewire\EmployeeRates;

use App\Models\EmployeeRate;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        $employeeRates = EmployeeRate::searchEmployeeRates($this->search)->latest()->paginate();

        return view('livewire.employee-rates.index', compact('employeeRates'));
    }
}
