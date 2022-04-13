<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Enums\PayslipAdjustmentType;
use App\Models\Payslip;
use App\Models\PayslipAdjustment as ModelsPayslipAdjustment;
use App\Traits\PayslipAdjustmentTrait;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class PayslipAdjustment extends Component
{
    use WithPagination, PayslipAdjustmentTrait;
    
    public $payslipId;

    public $isCreateModal = false;
    public $isEditModal = false;
    public $adjustmentType, $savedAmount;
    public ModelsPayslipAdjustment $payslipAdjustment;

    protected function rules()
    {
        return [
            'payslipAdjustment.reference_payslip_id' => ['nullable', 'exists:payslips,id'],
            'payslipAdjustment.amount' => ['required', 'numeric', 'gt:0'],
            'payslipAdjustment.payslip_adjustment_type' => ['required', new EnumValue(PayslipAdjustmentType::class)],
            'payslipAdjustment.remarks' => ['required'],
        ];
    }

    public function openCreateModal()
    {
        $this->emit('reset-selected-adjustment-type');

        $this->payslipAdjustment = new ModelsPayslipAdjustment();
        $this->payslipAdjustment->payslip_adjustment_type = PayslipAdjustmentType::CREDIT;
        $this->isCreateModal = true;
    }

    public function closePayslipAdjustmentModal()
    {
        $this->isCreateModal = false;
        $this->isEditModal = false;
    }

    public function openEditModal($payslipAdjustmentId)
    {
        $this->payslipAdjustment = ModelsPayslipAdjustment::find($payslipAdjustmentId);
        $this->emit('reset-selected-adjustment-type');
        $this->emit('reset-selected-reference-payslip');

        $this->adjustmentType = $this->payslipAdjustment->payslip_adjustment_type;
        $this->savedAmount = $this->payslipAdjustment->amount;

        $this->isEditModal = true;
    }

    public function deleteAdjustment($payslipAdjustmentId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteAdjustment', ['payslipAdjustmentId' => $payslipAdjustmentId]);
    }

    public function confirmDeleteAdjustment($payslipAdjustmentId)
    {
        $payslipAdjustment = ModelsPayslipAdjustment::find($payslipAdjustmentId);

        $this->adjustPayslip($payslipAdjustment, true);

        $payslipAdjustment->delete();
    }

    public function storeAdjustment()
    {
        $this->validate();

        $this->payslipAdjustment->payslip_id = $this->payslipId;

        if ($this->adjustmentType != $this->payslipAdjustment->payslip_adjustment_type) {
            $payslip = Payslip::find($this->payslipId);

            if ($this->adjustmentType == PayslipAdjustmentType::CREDIT) {
                $payslip->amount = $payslip->amount + $this->savedAmount;
            } elseif ($this->adjustmentType == PayslipAdjustmentType::DEBIT) {
                $payslip->amount = $payslip->amount - $this->savedAmount;
            }

            $payslip->save();
        }
        
        $this->payslipAdjustment->save();

        $this->adjustPayslip($this->payslipAdjustment);

        $this->closePayslipAdjustmentModal();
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
        $payslip = Payslip::find($this->payslipId);
        $payslipAdjustments = $payslip->payslipAdjustments()->paginate();
        
        $payslipAdjustmentTypes = PayslipAdjustmentType::getValues();
        $referencePayslips = Payslip::whereHas('payroll', function ($query) {
                $query->where('is_submitted', true);
            })->where('employee_id', $payslip->employee->id)
            ->get();

        return view('livewire.payroll.payslip.payslip-adjustment', compact('payslip', 'payslipAdjustments', 'payslipAdjustmentTypes', 'referencePayslips'));
    }
}
