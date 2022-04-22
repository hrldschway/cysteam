<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Models\EmployeeAllowance;
use App\Models\Payslip;
use App\Traits\EmployeeAllowanceTrait;
use App\Traits\PayslipItemTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Allowance extends Component
{
    use WithPagination, PayslipItemTrait, EmployeeAllowanceTrait;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $employeeId;
    public $isCreateAllowanceModal = false;
    public $isEditAllowanceModal = false;
    public $isButtonEnabled = true;
    public $isPayrollSubmitted = false;

    public EmployeeAllowance $employeeAllowance;

    protected $rules = [
        'employeeAllowance.name' => ['required'],
        'employeeAllowance.amount' => ['required', 'numeric', 'gt:0'],
    ];

    protected $validationAttributes = [
        'employeeAllowance.name' => 'name',
        'employeeAllowance.amount' => 'amount'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateAllowanceModal()
    {
        $this->reset('isButtonEnabled');

        $this->employeeAllowance = new EmployeeAllowance();
        
        $this->isCreateAllowanceModal = true;
    }

    public function openEditAllowanceModal(EmployeeAllowance $employeeAllowance)
    {
        $this->reset('isButtonEnabled');

        $this->employeeAllowance = $employeeAllowance;
        
        $this->isEditAllowanceModal = true;
    }

    public function closeModal()
    {
        $this->isCreateAllowanceModal = false;
        $this->isEditAllowanceModal = false;
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }
        
        $this->isButtonEnabled = false;
        
        $employeeAllowance = $this->employeeAllowance;
        $employeeAllowance->employee_id = $this->employeeId;
        $employeeAllowance->save();

        $this->checkForEmployeePayslips($employeeAllowance);

        $this->closeModal();
    }

    public function checkForEmployeePayslips(EmployeeAllowance $employeeAllowance, $isDeduct = false)
    {
        $employee = $employeeAllowance->employee;

        if ($employee->payslips->isEmpty()) {
            return;
        }

        $payslips = $employee->payslips()->whereHas('payroll', function ($query) {
            $query->where('is_submitted', false);
        })->get();

        if ($payslips) {
            foreach ($payslips as $payslip) {
                if ($isDeduct) {
                    $this->deductAllowanceFromPayslip($payslip, $employeeAllowance);
                } else {
                    $this->addAllowanceToPayslip($payslip, $employeeAllowance);
                }
            }
        }
    }

    public function confirmDeleteAllowance($employeeAllowanceId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteAllowance', ['employeeAllowanceId' => $employeeAllowanceId]);
    }

    public function confirmDelete(EmployeeAllowance $employeeAllowance)
    {
        $this->checkForEmployeePayslips($employeeAllowance, true);

        $employeeAllowance->delete();
    }

    public function mount($payslipId = null, $employeeId)
    {
        $this->employeeId = $employeeId;

        if ($payslipId) {
            $payslip = Payslip::find($payslipId);
            $payroll = $payslip->payroll;

            $this->isPayrollSubmitted = $payroll->is_submitted;
        }
    }

    public function render()
    {
        $employee = Employee::find($this->employeeId);
        $employeeAllowances = $employee->employeeAllowances()
            ->where('name', 'LIKE', '%' . $this->search . '%')
            ->paginate(15, ['*'], 'allowances');

        return view('livewire.employee.allowance', compact('employee', 'employeeAllowances'));
    }
}
