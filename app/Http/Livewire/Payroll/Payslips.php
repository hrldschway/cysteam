<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Payslip;
use App\Traits\PayslipDeductionTrait;
use App\Traits\PayslipItemTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Payslips extends Component
{
    use WithPagination, PayslipItemTrait, PayslipDeductionTrait;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $payrollId;

    public $search;

    public $isModal = false;

    public $payslipId;

    public $selectedEmployee;

    public $employees;

    public $remarks, $employee_id, $payroll_id;

    protected function rules()
    {
        return [
            'employee_id' => ['required'],
            'remarks' => ['nullable']
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'remarks',
            'payslipId',
            'selectedEmployee',
            'employees',
        ]);
    }

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployees();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->employee_id) {
            $this->dispatchBrowserEvent('reset-selected-employee');
        }

        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($payslipId)
    {
        $payslip = Payslip::find($payslipId);
        $this->payslipId = $payslipId;

        $this->employee_id = $payslip->employee_id;
        $this->payroll_id = $payslip->payroll_id;
        $this->remarks = $payslip->remarks;

        $employee = Employee::find($payslip->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        $payslip = Payslip::updateOrCreate(['id' => $this->payslipId], [
            'payroll_id' => $this->payrollId,
            'employee_id' => $validated['employee_id'],
            'remarks' => $validated['remarks'],
        ]);

        $this->generatePayslipItems($payslip);

        session()->flash('message', $this->payslipId ? 'Payslip was updated.' : 'Payslip was created.');

        $this->closeCreateModal();
    }

    public function confirmDeletePayslip($payslipId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeletePayslip', ['payslipId' => $payslipId]);
    }

    public function confirmDelete(Payslip $payslip)
    {
        session()->flash('message', 'Payslip was deleted!');

        $payroll = $payslip->payroll;

        if ($payslip->payslipAdjustments->isNotEmpty()) {
            $payslip->payslipAdjustments()->delete();
        }

        if ($payslip->payslipDeductions->isNotEmpty()) {
            $payslip->payslipDeductions()->delete();
        }

        if ($payslip->payslipItems->isNotEmpty()) {
            $payslip->payslipItems()->delete();
        }

        $payslip->delete();

        $payroll->amount = $payroll->payslips()->sum('amount');
        $payroll->save();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($payrollId)
    {
        $this->payrollId = $payrollId;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $payroll = Payroll::find($this->payrollId);

        $payslips = $payroll->payslips()->searchPayslips($this->search)->latest()->paginate();

        return view('livewire.payroll.payslips', compact('payroll', 'payslips'));
    }
}
