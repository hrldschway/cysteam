<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payslip;
use App\Models\PayslipItem as ModelsPayslipItem;
use Livewire\Component;
use Livewire\WithPagination;

class PayslipItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;

    public $isAttachHolidayModal = false;
    public $payslipItemId;
    public $selectedHoliday;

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

        $payslipItem = ModelsPayslipItem::find($this->payslipItemId);
        $payslipItem->employee_shift_holiday_id = $validatedData['selectedHoliday'];
        $payslipItem->save();

        $this->closeAttachHolidayModal();
    }

    public function detachHoliday(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->employee_shift_holiday_id = null;
        $payslipItem->save();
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
        $payslipItems = $payslip->payslipItems()->paginate(30);
        
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
