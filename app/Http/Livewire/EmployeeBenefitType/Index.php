<?php

namespace App\Http\Livewire\EmployeeBenefitType;

use App\Models\EmployeeBenefitType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employeeBenefitTypes = EmployeeBenefitType::searchEmployeeBenefitTypes($this->search)->latest()->paginate();

        return view('livewire.employee-benefit-type.index', compact('employeeBenefitTypes'));
    }
}
