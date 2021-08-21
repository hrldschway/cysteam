<?php

namespace App\Http\Livewire\Department;

use App\Models\Department;
use App\Models\Employee as Staff;
use Livewire\Component;
use Livewire\WithPagination;

class Employee extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $departmentId;

    public function mount($departmentId)
    {
        $this->departmentId = $departmentId;
    }

    public function render(Department $department)
    {
        $department = Department::find($this->departmentId);

        $employees = Staff::whereHas('employeeJob', function ($query) use ($department) {
            $query->whereHas('department', function ($query) use ($department) {
                $query->where('id', $department->id);
            });
        })->get();

        return view('livewire.department.employee', compact('department', 'employees'));
    }
}
