<?php

namespace App\Http\Livewire\EmployeeBenefit;

use App\Models\EmployeeBenefit;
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
        $employeeBenefits = EmployeeBenefit::searchEmployeeBenefits($this->search)->latest()->paginate();

        return view('livewire.employee-benefit.index', compact('employeeBenefits'));
    }
}
