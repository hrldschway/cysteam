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

    public $employeeAllowanceId, $name, $amount;
    public $allowance = 0;

    protected $rules = [
        'name' => ['required'],
        'amount' => ['required', 'numeric', 'gt:0'],
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'employeeAllowanceId',
            'name',
            'amount',
            'allowance',
            'isButtonEnabled',
        ]);
    }

    public function openCreateAllowanceModal()
    {
        $this->resetForm();
        
        $this->isCreateAllowanceModal = true;
    }

    public function openEditAllowanceModal(EmployeeAllowance $employeeAllowance)
    {
        $this->resetForm();

        $this->employeeAllowanceId = $employeeAllowance->id;
        $this->name = $employeeAllowance->name;
        $this->amount = $employeeAllowance->amount;
        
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

        $allowance = EmployeeAllowance::find($this->employeeAllowanceId);

        if ($allowance) {
            $this->allowance = $allowance->amount;
        }

        $employeeAllowance = EmployeeAllowance::updateOrCreate(
            ['id' => $this->employeeAllowanceId], [
                'employee_id' => $this->employeeId,
                'name' => $this->validate()['name'],
                'amount' => $this->validate()['amount']
            ]
        );
        
        $employeeAllowance->save();

        $this->checkForEmployeePayslips($employeeAllowance);

        $this->closeModal();
        $this->emit('updatePayslipDetails');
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

        if (!$payslips) {
            return;
        }

        foreach ($payslips as $payslip) {
            if ($isDeduct) {
                $this->deductAllowanceFromPayslip($payslip, $employeeAllowance);
                continue;
            }

            if ($this->amount != $this->allowance) {
                if ($this->employeeAllowanceId) {
                    $payslip->amount = $payslip->amount - $this->allowance;
                    $payslip->gross_pay = $payslip->gross_pay - $this->allowance;
                    $payslip->save();
                }

                $this->addAllowanceToPayslip($payslip, $employeeAllowance);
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
        $this->emit('updatePayslipDetails');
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
