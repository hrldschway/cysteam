<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteEmployee'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Employee $employee)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Employee',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteEmployee',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['employee' => $employee->id]
        ]);
    }

    public function deleteEmployee($data)
    {
        if ($employee = Employee::find(Arr::get($data, 'data.employee'))) {
            $employee->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The employee has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $employees = Employee::searchEmployees($this->search)->latest()->paginate();

        return view('livewire.employee.index', compact('employees'));
    }
}
