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
    public $isButtonEnabled = true;

    public $payslipAdjustmentId, $reference_payslip_id, $amount, $payslip_adjustment_type, $remarks;

    protected function rules()
    {
        return [
            'reference_payslip_id' => ['nullable', 'exists:payslips,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payslip_adjustment_type' => ['required', new EnumValue(PayslipAdjustmentType::class)],
            'remarks' => ['required'],
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'payslipAdjustmentId',
            'reference_payslip_id',
            'amount',
            'payslip_adjustment_type',
            'remarks',
            'adjustmentType',
            'savedAmount',
            'isButtonEnabled'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->emit('reset-selected-adjustment-type');
        
        $this->payslip_adjustment_type = PayslipAdjustmentType::CREDIT;
        $this->isCreateModal = true;
    }

    public function closePayslipAdjustmentModal()
    {
        $this->isCreateModal = false;
        $this->isEditModal = false;
    }

    public function openEditModal($payslipAdjustmentId)
    {
        $this->resetForm();
        $payslipAdjustment = ModelsPayslipAdjustment::find($payslipAdjustmentId);
        
        $this->payslipAdjustmentId = $payslipAdjustment->id;
        $this->reference_payslip_id = $payslipAdjustment->reference_payslip_id;
        $this->amount = $payslipAdjustment->amount;
        $this->payslip_adjustment_type = $payslipAdjustment->payslip_adjustment_type;
        $this->remarks = $payslipAdjustment->remarks;


        $this->emit('reset-selected-adjustment-type');
        $this->emit('reset-selected-reference-payslip');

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
        $this->emit('updatePayslipDetails');
    }

    public function updatePayslip(Payslip $payslip, ModelsPayslipAdjustment $payslipAdjustment)
    {
        if ($payslipAdjustment->payslip_adjustment_type == PayslipAdjustmentType::CREDIT) {
            $payslip->amount = $payslip->amount + $payslipAdjustment->amount;
            $payslip->total_deductions = $payslip->total_deductions - $payslipAdjustment->amount;
        } elseif ($payslipAdjustment->payslip_adjustment_type == PayslipAdjustmentType::DEBIT) {
            $payslip->amount = $payslip->amount - $payslipAdjustment->amount;
            $payslip->gross_pay = $payslip->gross_pay - $payslipAdjustment->amount;
        }

        $payslip->save();
    }

    public function storeAdjustment()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $adjustment = ModelsPayslipAdjustment::find($this->payslipAdjustmentId);
        $payslip = Payslip::find($this->payslipId);

        $adjustmentAmount = 0;

        if ($adjustment) {
            $adjustmentAmount = $adjustment->amount;
        }

        if ($this->payslipAdjustmentId && $this->validate()['amount'] != $adjustment->amount) {
            $this->updatePayslip($payslip, $adjustment);
        }

        if ($adjustment && $this->validate()['payslip_adjustment_type'] != $adjustment->payslip_adjustment_type
            && $this->validate()['amount'] == $adjustment->amount) {
            $this->updatePayslip($payslip, $adjustment);
        }

        $payslipAdjustment = ModelsPayslipAdjustment::updateOrCreate(
            ['id' => $this->payslipAdjustmentId], [
                'payslip_id' => $this->payslipId,
                'amount' => $this->validate()['amount'],
                'payslip_adjustment_type' => $this->validate()['payslip_adjustment_type'],
                'remarks' => $this->validate()['remarks']
            ]
        );

        if ($this->validate()['reference_payslip_id']) {
            $payslipAdjustment->reference_payslip_id = $this->validate()['reference_payslip_id'];
        }
        
        $payslipAdjustment->save();

        if ($this->validate()['amount'] != $adjustmentAmount || $this->validate()['payslip_adjustment_type'] != $adjustment->payslip_adjustment_type) {
            $this->adjustPayslip($payslipAdjustment);
        }

        $this->closePayslipAdjustmentModal();
        $this->emit('updatePayslipDetails');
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
