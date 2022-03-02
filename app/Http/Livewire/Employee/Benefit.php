<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Models\EmployeeBenefit;
use App\Traits\PayslipDeductionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Benefit extends Component
{
    use WithPagination, PayslipDeductionTrait;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public $search;
    public $employeeId;

    public EmployeeBenefit $employeeBenefit;
    public $isCreateBenefitModal = false;
    public $isEditBenefitModal = false;

    protected function rules()
    {
        return [
            'employeeBenefit.employee_benefit_type_id' => [
                'required',
                'exists:employee_benefit_types,id',
                function ($attribute, $value, $fail) {
                    $employee = Employee::find($this->employeeId);
                    $employeeBenefits = $employee->employeeBenefits;
                    
                    if (!$this->employeeBenefit->id && $employeeBenefits->contains('employee_benefit_type_id', $this->employeeBenefit->employee_benefit_type_id)) {
                        $fail('The employee benefit type has already been taken.');
                    }
                },
            ],
            'employeeBenefit.employee_share_amount' => ['required', 'numeric', 'min:0'],
            'employeeBenefit.employer_share_amount' => ['required', 'numeric', 'min:0'],
            'employeeBenefit.is_based_on_salary' => ['nullable', 'boolean'],
        ];
    }

    protected $validationAttributes = [
        'employeeBenefit.employee_benefit_type_id' => 'employee benefit type',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function getEmployeeBenefitTypes()
    {
        $this->dispatchBrowserEvent('load-types');
    }

    public function clearSelect()
    {
        $this->dispatchBrowserEvent('clear-select');
    }
    
    public function openCreateBenefitModal()
    {
        $this->isCreateBenefitModal = true;
        $this->employeeBenefit = new EmployeeBenefit();
        $this->getEmployeeBenefitTypes();
    }

    public function openEditBenefitModal(EmployeeBenefit $employeeBenefit)
    {
        $this->isEditBenefitModal = true;
        $this->employeeBenefit = $employeeBenefit;
    }

    public function closeModal()
    {
        $this->isCreateBenefitModal = false;
        $this->isEditBenefitModal = false;
        $this->clearSelect();
    }

    public function confirmDeleteBenefit($employeeBenefitId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteBenefit', ['employeeBenefitId' => $employeeBenefitId]);
    }

    public function confirmDelete($employeeBenefitId)
    {
        EmployeeBenefit::find($employeeBenefitId)->delete();
    }

    public function store()
    {
        $this->validate();

        $this->employeeBenefit->employee_id = $this->employeeId;

        if (!$this->employeeBenefit->is_based_on_salary) {
            $this->employeeBenefit->is_based_on_salary = false;
        }

        $this->employeeBenefit->save();

        
        $this->checkForEmployeePayslips($this->employeeBenefit);
        $this->closeModal();
    }

    public function checkForEmployeePayslips(EmployeeBenefit $employeeBenefit)
    {
        $employee = Employee::find($employeeBenefit->employee->id);
        
        $payslips = $employee->payslips()->whereHas('payroll', function ($query) {
            $query->where('is_submitted', false);
        })->get();
        
        if ($payslips) {
            foreach ($payslips as $payslip) {
                $this->addPayslipDeduction($payslip, $employeeBenefit);

                if ($payslip->is_done) $payslip->update([
                    'is_done' => false
                ]);
            }
        }
    }

    public function getEmployeeBenefits(Employee $employee)
    {
        $employeeBenefits = $employee->employeeBenefits();

        if ($this->search) {
            $employeeBenefits->whereHas('employeeBenefitType', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            });
        }

        return $employeeBenefits->latest()->paginate(15, ['*'], 'benefits');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($employeeId)
    {
        $this->employeeId = $employeeId;
    }

    public function render()
    {
        $employee = Employee::find($this->employeeId);

        $employeeBenefits = $this->getEmployeeBenefits($employee);

        return view('livewire.employee.benefit', compact('employee', 'employeeBenefits'));
    }
}
