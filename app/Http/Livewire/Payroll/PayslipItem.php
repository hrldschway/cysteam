<?php

namespace App\Http\Livewire\Payroll;

use App\Enums\PayslipItemDtrState;
use App\Models\Payslip;
use App\Models\PayslipItem as ModelsPayslipItem;
use Livewire\Component;
use Livewire\WithPagination;

class PayslipItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;
    public $payslipItemId;

    public $isSetStateModal = false;
    public $selectedState;
    public $dtrStates;

    public $isAttachHolidayModal = false;
    public $selectedHoliday;

    public function openSetStateModal(ModelsPayslipItem $payslipItem)
    {
        $this->reset(['payslipItemId', 'isSetStateModal', 'selectedState']);
        $this->payslipItemId = $payslipItem->id;
        $this->isSetStateModal = true;
    }

    public function closeStateModal()
    {
        if ($this->selectedState) {
            $this->dispatchBrowserEvent('reset-selected-state');
        }

        $this->reset(['payslipItemId', 'selectedState']);
        $this->isSetStateModal = false;
    }

    public function attachState()
    {
        $validatedData = $this->validate(
            ['selectedState' => 'required|enum_value:' . PayslipItemDtrState::class],
            [
                'selectedState.required' => 'The :attribute cannot be empty.',
                'selectedState.enum_value' => 'The :attribute is not valid.'
            ],
            ['selectedState' => 'DTR State']
        );

        $this->updatedPayslipItem('dtr_state', $validatedData['selectedState']);

        $this->closeStateModal();
    }

    public function openAttachHolidayModal(ModelsPayslipItem $payslipItem)
    {
        $this->reset(['payslipItemId', 'isAttachHolidayModal', 'selectedHoliday']);
        $this->payslipItemId = $payslipItem->id;
        $this->isAttachHolidayModal = true;
    }

    public function closeAttachHolidayModal()
    {
        if ($this->selectedHoliday) {
            $this->dispatchBrowserEvent('reset-selected-holiday');
        }

        $this->reset(['payslipItemId', 'selectedHoliday']);
        $this->isAttachHolidayModal = false;
    }

    public function attachHoliday()
    {
        $validatedData = $this->validate(
            ['selectedHoliday' => 'required|exists:employee_shift_holidays,id'],
            [
                'selectedHoliday.required' => 'The :attribute cannot be empty.',
                'selectedHoliday.exists' => 'The :attribute does not exists.'
            ],
            ['selectedHoliday' => 'Holiday']
        );
        
        $this->updatedPayslipItem('employee_shift_holiday_id', $validatedData['selectedHoliday']);

        $this->closeAttachHolidayModal();
    }

    public function detachHoliday(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->employee_shift_holiday_id = null;
        $payslipItem->save();
    }
    
    public function updatedPayslipItem($field, $value)
    {
        $payslipItem = ModelsPayslipItem::find($this->payslipItemId);
        $payslipItem->setAttribute($field, $value)->save();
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
        $payslipItems = $payslip->payslipItems()->orderBy('date_at')->paginate(30);
        
        $this->dtrStates = PayslipItemDtrState::getValues();
        
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
