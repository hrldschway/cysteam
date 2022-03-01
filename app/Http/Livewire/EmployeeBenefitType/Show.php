<?php

namespace App\Http\Livewire\EmployeeBenefitType;

use App\Models\EmployeeBenefitType;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $employeeBenefitTypeId;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getEmployeeBenefits(EmployeeBenefitType $employeeBenefitType)
    {
        $employeeBenefits = $employeeBenefitType->employeeBenefits();

        if ($this->search) {
            $employeeBenefits->whereHas('employee', function ($query) {
                $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
            });
        }

        return $employeeBenefits->paginate();
    }

    public function mount($employeeBenefitTypeId)
    {
        $this->employeeBenefitTypeId = $employeeBenefitTypeId;
    }

    public function render()
    {
        $employeeBenefitType = EmployeeBenefitType::find($this->employeeBenefitTypeId);
        $employeeBenefits = $this->getEmployeeBenefits($employeeBenefitType);

        return view('livewire.employee-benefit-type.show', compact('employeeBenefitType', 'employeeBenefits'));
    }
}
