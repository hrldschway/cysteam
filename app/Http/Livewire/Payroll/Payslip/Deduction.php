<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\EmployeeDeduction;
use App\Models\Payslip;
use App\Models\PayslipDeduction;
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
    public  $isEditDeductionModal = false;
    public EmployeeDeduction $employeeDeduction;

    protected function rules()
    {
        return [
            'employeeDeduction.name' => ['required'],
            'employeeDeduction.amount' => ['required', 'numeric', 'gt:0'],
        ];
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
        $this->isDeductionModal = true;
        $this->employeeDeduction = new EmployeeDeduction();
    }

    public function closeDeductionModal()
    {
        $this->isDeductionModal = false;
        $this->isEditDeductionModal = false;
    }

    public function openEditDeductionModal($payslipDeductionId)
    {
        $this->isEditDeductionModal = true;
        
        $payslipDeduction = PayslipDeduction::find($payslipDeductionId);
        $this->employeeDeduction = $payslipDeduction->source;
    }

    public function storeDeduction()
    {
        $this->validate();
        
        $payslip = $this->getPayslip();
        $this->employeeDeduction->employee_id = $payslip->employee->id;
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

        return view('livewire.payroll.payslip.deduction', compact('payslip', 'payslipDeductions'));
    }
}
