<?php

namespace App\Http\Livewire\Department;

use App\Models\Department;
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
        $departments = Department::searchDepartments($this->search)->latest()->paginate();

        return view('livewire.department.index', compact('departments'));
    }
}
