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
    public ModelsPayslipAdjustment $payslipAdjustment;

    protected function rules()
    {
        return [
            'payslipAdjustment.amount' => ['required', 'numeric', 'gt:0'],
            'payslipAdjustment.payslip_adjustment_type' => ['required', new EnumValue(PayslipAdjustmentType::class)],
            'payslipAdjustment.remarks' => ['nullable'],
        ];
    }

    protected $validationAttributes = [
        'payslipAdjustment.payslip_adjustment_type' => 'payslip adjustment type',
    ];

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

        $this->isEditModal = true;
    }

    public function confirm($payslipAdjustmentId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payslipAdjustmentId' => $payslipAdjustmentId]);
    }

    public function confirmDelete($payslipAdjustmentId)
    {
        $payslipAdjustment = ModelsPayslipAdjustment::find($payslipAdjustmentId);

        $this->adjustPayslip($payslipAdjustment, true);

        $payslipAdjustment->delete();
    }

    public function storeAdjustment()
    {
        $this->validate();

        $this->payslipAdjustment->payslip_id = $this->payslipId;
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

        return view('livewire.payroll.payslip.payslip-adjustment', compact('payslip', 'payslipAdjustments', 'payslipAdjustmentTypes'));
    }
}
