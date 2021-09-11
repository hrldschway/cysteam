<?php

namespace App\Http\Livewire\EmployeeJob;

use App\Models\EmployeeJob;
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
        $employeeJobs = EmployeeJob::searchEmployeeJobs($this->search)->latest()->paginate();

        return view('livewire.employee-job.index', compact('employeeJobs'));
    }
}
