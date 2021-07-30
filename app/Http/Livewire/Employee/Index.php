<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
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
        $employees = Employee::searchEmployees($this->search)->latest()->paginate();

        return view('livewire.employee.index', compact('employees'));
    }
}
