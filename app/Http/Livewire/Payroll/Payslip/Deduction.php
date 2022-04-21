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
    public $isButtonEnabled = true;

    public $payslipDeductionTypeId, $name, $amount, $employeeDeductionId;

    protected function rules()
    {
        $validations = [];

        if (!$this->payslipDeductionTypeId) {
            $validations = array_merge([
                'name' => ['required']
            ], $validations);
        } else {
            $validations = array_merge([
                'name' => ['nullable']
            ], $validations);
        }

        return array_merge([
            'payslipDeductionTypeId' => ['nullable', 'exists:payslip_deduction_types,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ], $validations);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'payslipDeductionTypeId',
            'name',
            'amount',
            'employeeDeductionId',
            'isButtonEnabled'
        ]);
    }

    public function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    public function openCreateDeductionModal()
    {
        $this->resetForm();
        $this->isDeductionModal = true;

        $this->dispatchBrowserEvent('load-payslip-deduction-types');
    }

    public function closeDeductionModal()
    {
        $this->isDeductionModal = false;
        $this->isEditDeductionModal = false;
    }

    public function openEditDeductionModal($payslipDeductionId)
    {
        $this->resetForm();
        $this->isEditDeductionModal = true;
        
        $payslipDeduction = PayslipDeduction::find($payslipDeductionId);
        $employeeDeduction = $payslipDeduction->source;
        $this->employeeDeductionId = $employeeDeduction->id;
        
        $this->name = $employeeDeduction->name;
        $this->amount = $employeeDeduction->amount;

        if ($employeeDeduction->payslipDeductionType) {
            $this->payslipDeductionTypeId = $employeeDeduction->payslipDeductionType->id;
        }
        
        $this->dispatchBrowserEvent('reset-selected-payslip-deduction-type');
    }

    public function storeDeduction()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;
        
        $payslip = $this->getPayslip();

        if ($this->employeeDeductionId) {
            $deduction = EmployeeDeduction::find($this->employeeDeductionId);

            if ($this->validate()['amount'] != $deduction->amount) {
                $payslip->amount = $payslip->amount + $deduction->amount;
                $payslip->save();

                $payslipDeduction = $deduction->payslipDeduction;
                $payslipDeduction->is_deducted = false;
                $payslipDeduction->save();
            }
        }

        $employeeDeduction = EmployeeDeduction::updateOrCreate(
            ['id' => $this->employeeDeductionId], [
                'employee_id' => $payslip->employee->id,
                'name' => $this->validate()['name'],
                'amount' => $this->validate()['amount']
            ]
        );

        if ($this->validate()['payslipDeductionTypeId']) {
            $employeeDeduction->payslip_deduction_type_id = $this->validate()['payslipDeductionTypeId'];
            $employeeDeduction->name = null;
        } elseif (!$this->validate()['payslipDeductionTypeId'] && $employeeDeduction->payslip_deduction_type_id) {
            $employeeDeduction->payslip_deduction_type_id = null;
        }

        $employeeDeduction->save();

        $this->generatePayslipDeduction($employeeDeduction);
        $this->closeDeductionModal();

        $this->emit('savePayslip');
    }

    public function generatePayslipDeduction(EmployeeDeduction $employeeDeduction)
    {
        $payslip = $this->getPayslip();

        $payslipDeduction = PayslipDeduction::firstOrNew([
            'payslip_id' => $payslip->id,
            'source_id' => $employeeDeduction->id,
            'source_type' => get_class($employeeDeduction),
        ]);
        
        $payslipDeduction->amount = $employeeDeduction->amount;
        $payslipDeduction->save();
    }

    public function saveDeductions(Payslip $payslip)
    {
        $this->deductPayslip($payslip);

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
        $payslip = $payslipDeduction->payslip;

        if ($payslipDeduction->is_deducted) {
            $payslip->amount = $payslip->amount + $payslipDeduction->amount;
            $payslip->save();
        }

        if ($payslipDeduction->source_type == EmployeeDeduction::class) {
            $employeeDeduction = $payslipDeduction->source;
            $employeeDeduction->delete();
        }

        $payslipDeduction->delete();

        $this->emit('savePayslip');
    }
    
    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $payslip = $this->getPayslip();
        $payslipDeductions = $payslip->payslipDeductions()->paginate();
        $payslipDeductionTypes = PayslipDeductionType::all();

        return view('livewire.payroll.payslip.deduction', compact('payslip', 'payslipDeductions', 'payslipDeductionTypes'));
    }
}
