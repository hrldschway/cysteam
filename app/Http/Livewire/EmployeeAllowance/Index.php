<?php

namespace App\Http\Livewire\EmployeeAllowance;

use App\Models\Employee;
use App\Models\EmployeeAllowance;
use App\Traits\EmployeeAllowanceTrait;
use App\Traits\PayslipItemTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, EmployeeAllowanceTrait, PayslipItemTrait;

    public $search;

    public $isModal = false;

    public $employeeAllowanceId;

    public $selectedEmployee;

    public $employees;

    public $employee_id, $name, $amount;

    protected function rules()
    {       
        return [
            'employee_id' => ['bail', 'required'],
            'name' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric', 'min:0'],
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
    ];

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'name',
            'amount',
            'employeeAllowanceId',
            'employees'
        ]);
    }

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployees();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($employeeAllowanceId)
    {
        $employeeAllowance = EmployeeAllowance::find($employeeAllowanceId);
        $this->employeeAllowanceId = $employeeAllowanceId;

        $this->employee_id = $employeeAllowance->employee_id;
        $this->name = $employeeAllowance->name;
        $this->amount = $employeeAllowance->amount;

        $employee = Employee::find($employeeAllowance->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        $employeeAllowance = EmployeeAllowance::updateOrCreate(['id' => $this->employeeAllowanceId], [
            'employee_id' => $validated['employee_id'],
            'name' => $validated['name'],
            'amount' => $validated['amount'],
        ]);

        if ($employeeAllowance->employee->payslips->isNotEmpty()) {
            $this->checkForEmployeePayslips($employeeAllowance);
        }

        session()->flash('message', $this->employeeAllowanceId ? 'Employee Allowance was updated.' : 'Employee Allowance was created.');

        $this->closeCreateModal();
    }

    public function checkForEmployeePayslips(EmployeeAllowance $employeeAllowance, $isDeduct = false)
    {
        $employee = $employeeAllowance->employee;

        if ($employee->payslips->isEmpty()) {
            $employeeAllowance->delete();
            return;
        }

        $payslips = $employee->payslips()->whereHas('payroll', function ($query) {
            $query->where('is_submitted', false);
        })->get();

        if (!$payslips) {
            $employeeAllowance->delete();
            return;
        }

        foreach ($payslips as $payslip) {
            if ($isDeduct) {
                $this->deductAllowanceFromPayslip($payslip, $employeeAllowance);
                $employeeAllowance->delete();
            }

            foreach ($payslip->payslipItems as $payslipItem) {
                $this->generatePayslipItemAmount($payslipItem);
            }
        }
    }

    public function confirmDeleteEmployeeAllowance($employeeAllowanceId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeAllowance', ['employeeAllowanceId' => $employeeAllowanceId]);
    }

    public function confirmDelete(EmployeeAllowance $employeeAllowance)
    {
        session()->flash('message', 'Employee Allowance was deleted!');

        $this->checkForEmployeePayslips($employeeAllowance, true);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $employeeAllowances = EmployeeAllowance::searchEmployeeAllowances($this->search)->latest()->paginate();

        return view('livewire.employee-allowance.index', compact('employeeAllowances'));
    }
}
