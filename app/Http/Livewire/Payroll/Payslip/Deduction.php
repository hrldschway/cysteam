<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\EmployeeDeduction;
use App\Models\Payslip;
use App\Models\PayslipDeduction;
use App\Models\PayslipDeductionType;
use App\Traits\PayslipDeductionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Deduction extends Component
{
    use WithPagination, PayslipDeductionTrait;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['checkDeductions'];

    public $payslipId;
    public $isDeducted = false;

    public $isDeductionModal = false;
    public $isEditDeductionModal = false;
    public EmployeeDeduction $employeeDeduction;

    public $payslipDeductionTypeId;

    protected function rules()
    {
        $validations = [];

        if (!$this->payslipDeductionTypeId) {
            $validations = array_merge([
                'employeeDeduction.name' => ['required']
            ], $validations);
        } else {
            $validations = array_merge([
                'employeeDeduction.name' => ['nullable']
            ], $validations);
        }

        return array_merge([
            'payslipDeductionTypeId' => ['nullable', 'exists:payslip_deduction_types,id'],
            'employeeDeduction.amount' => ['required', 'numeric', 'gt:0'],
        ], $validations);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function checkDeductions()
    {
        $payslip = $this->getPayslip();

        $this->isDeducted = !$payslip->payslipDeductions->contains('is_deducted', false);
    }

    public function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    public function openCreateDeductionModal()
    {
        $this->reset('payslipDeductionTypeId');
        $this->isDeductionModal = true;

        $this->dispatchBrowserEvent('load-payslip-deduction-types');
        $this->employeeDeduction = new EmployeeDeduction();
    }

    public function closeDeductionModal()
    {
        $this->isDeductionModal = false;
        $this->isEditDeductionModal = false;
    }

    public function openEditDeductionModal($payslipDeductionId)
    {
        $this->reset('payslipDeductionTypeId');
        $this->isEditDeductionModal = true;
        
        $payslipDeduction = PayslipDeduction::find($payslipDeductionId);
        $this->employeeDeduction = $payslipDeduction->source;
        
        $this->dispatchBrowserEvent('reset-selected-payslip-deduction-type');

        if ($this->employeeDeduction->payslipDeductionType) {
            $this->payslipDeductionTypeId = $this->employeeDeduction->payslipDeductionType->id;
        }
    }

    public function storeDeduction()
    {
        $this->validate();
        
        $payslip = $this->getPayslip();
        $this->employeeDeduction->employee_id = $payslip->employee->id;

        if ($this->validate()['payslipDeductionTypeId']) {
            $this->employeeDeduction->payslip_deduction_type_id = $this->validate()['payslipDeductionTypeId'];
            $this->employeeDeduction->name = null;
        } elseif (!$this->validate()['payslipDeductionTypeId'] && $this->employeeDeduction->payslip_deduction_type_id) {
            $this->employeeDeduction->payslip_deduction_type_id = null;
        }

        $this->employeeDeduction->save();

        $this->generatePayslipDeduction();
        $this->closeDeductionModal();
    }

    public function generatePayslipDeduction()
    {
        $payslip = $this->getPayslip();

        $payslipDeduction = PayslipDeduction::firstOrNew([
            'payslip_id' => $payslip->id,
            'source_id' => $this->employeeDeduction->id,
            'source_type' => get_class($this->employeeDeduction),
        ]);
        
        $payslipDeduction->amount = $this->employeeDeduction->amount;
        $payslipDeduction->save();
    }

    public function saveDeductions(Payslip $payslip)
    {
        $this->deductPayslip($payslip);

        $this->checkDeductions();

        if (!$payslip->payslipItems()->where('is_approved', false)->count()
            && !$payslip->payslipDeductions()->where('is_deducted', false)->count()) {
            $payslip->is_done = true;
            $payslip->save();
        }
    }

    public function deleteDeduction($payslipDeductionId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteDeduction', ['payslipDeductionId' => $payslipDeductionId]);
    }

    public function confirmDeleteDeduction($payslipDeductionId)
    {
        $payslipDeduction = PayslipDeduction::find($payslipDeductionId);

        if ($payslipDeduction->is_deducted) {
            $payslip = $payslipDeduction->payslip;
            $payslip->amount = $payslip->amount + $payslipDeduction->amount;
            $payslip->save();
        }

        if ($payslipDeduction->source_type == EmployeeDeduction::class) {
            $employeeDeduction = $payslipDeduction->source;
            $employeeDeduction->delete();
        }

        $payslipDeduction->delete();
    }
    
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
        $this->checkDeductions();
    }

    public function render()
    {
        $payslip = $this->getPayslip();
        $payslipDeductions = $payslip->payslipDeductions()->paginate();
        $payslipDeductionTypes = PayslipDeductionType::all();

        return view('livewire.payroll.payslip.deduction', compact('payslip', 'payslipDeductions', 'payslipDeductionTypes'));
    }
}
