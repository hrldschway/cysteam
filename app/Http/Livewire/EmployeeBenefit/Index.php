<?php

namespace App\Http\Livewire\EmployeeBenefit;

use App\Models\Employee;
use App\Models\EmployeeBenefit as EmployeeBenefitModel;
use App\Models\EmployeeBenefitType;
use App\Traits\PayslipDeductionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, PayslipDeductionTrait;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $employeeBenefitId;

    public $selectedEmployee;

    public $selectedEmployeeBenefitType;

    public $employees;

    public $employeeBenefitTypes;

    public $employee_id, $employee_benefit_type_id, $employee_share_amount, $employer_share_amount;
    public $is_based_on_salary = false;

    protected function rules()
    {       
        return [
            'employee_id' => ['bail', 'required'],
            'employee_benefit_type_id' => ['bail', 'required'],
            'employee_share_amount' => ['bail', 'required', 'numeric', 'min:0'],
            'employer_share_amount' => ['bail', 'required', 'numeric', 'min:0'],
            'is_based_on_salary' => ['bail', 'boolean', 'required'],
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
        'employee_benefit_type_id' => 'employee benefit type',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'employee_benefit_type_id',
            'employee_share_amount',
            'employer_share_amount',
            'is_based_on_salary',
            'selectedEmployee',
            'selectedEmployeeBenefitType',
            'employeeBenefitId',
            'employees',
            'employeeBenefitTypes',
        ]);
    }

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function getEmployeeBenefitTypes()
    {
        $this->dispatchBrowserEvent('load-types');
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployees();
        $this->getEmployeeBenefitTypes();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($employeeBenefitId)
    {
        $employeeBenefit = EmployeeBenefitModel::find($employeeBenefitId);
        $this->employeeBenefitId = $employeeBenefitId;

        $this->employee_id = $employeeBenefit->employee_id;
        $this->employee_benefit_type_id = $employeeBenefit->employee_benefit_type_id;
        $this->employee_share_amount = $employeeBenefit->employee_share_amount;
        $this->employer_share_amount = $employeeBenefit->employer_share_amount;
        $this->is_based_on_salary = $employeeBenefit->is_based_on_salary;

        $employee = Employee::find($employeeBenefit->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $employeeBenefitType = EmployeeBenefitType::find($employeeBenefit->employeeBenefitType->id);
        $this->selectedEmployeeBenefitType = $employeeBenefitType->name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        $employeeBenefit = EmployeeBenefitModel::updateOrCreate(['id' => $this->employeeBenefitId], [
            'employee_id' => $validated['employee_id'],
            'employee_benefit_type_id' => $validated['employee_benefit_type_id'],
            'employee_share_amount' => $validated['employee_share_amount'],
            'employer_share_amount' => $validated['employer_share_amount'],
            'is_based_on_salary' => $validated['is_based_on_salary'],
        ]);

        $this->checkForEmployeePayslips($employeeBenefit);

        session()->flash('message', $this->employeeBenefitId ? 'Employee Benefit was updated.' : 'Employee Benefit was created.');

        $this->closeCreateModal();
    }

    public function checkForEmployeePayslips(EmployeeBenefitModel $employeeBenefit)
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

    public function confirmDelete($employeeBenefitId)
    {
        session()->flash('message', 'Employee Benefit was deleted!');

        EmployeeBenefitModel::find($employeeBenefitId)->delete();
    }

    public function confirmDeleteEmployeeBenefit($employeeBenefitId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeBenefit', ['employeeBenefitId' => $employeeBenefitId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $employeeBenefits = EmployeeBenefitModel::searchEmployeeBenefits($this->search)->latest()->paginate();

        return view('livewire.employee-benefit.index', compact('employeeBenefits'));
    }
}
