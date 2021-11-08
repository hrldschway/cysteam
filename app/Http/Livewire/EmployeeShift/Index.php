<?php

namespace App\Http\Livewire\EmployeeShift;

use App\Models\EmployeeShift;
use Livewire\Component;
use Livewire\WithPagination;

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
        $employeeShifts = EmployeeShift::searchEmployeeShifts($this->search)->latest()->paginate();

        return view('livewire.employee-shift.index', compact('employeeShifts'));
    }

    public function getListeners()
    {
        return [
            'employeeShiftCreated' =>'$refresh',
        ];
    }
}
