<?php

namespace App\Http\Livewire\Payroll;

use App\Enums\PayslipItemDtrState;
use App\Enums\PayType;
use App\Models\Payslip;
use App\Models\PayslipItem as ModelsPayslipItem;
use App\Traits\PayslipItemTrait;
use Livewire\Component;
use Livewire\WithPagination;

class PayslipItem extends Component
{
    use WithPagination, PayslipItemTrait;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;
    public $payslipItemId;

    public $isSetStateModal = false;
    public $selectedState;
    public $dtrStates;

    public $isAttachHolidayModal = false;
    public $selectedHoliday;

    public $payslipItemIds = [];
    public $hours = [];
    public $overtime = [];
    public $isToApprove = false;
    public $isPayslipItemsApproved = false;

    protected function rules()
    {
        $validations = [];

        foreach ($this->payslipItemIds as $payslipItemId) {
            $validations = array_merge([
                'hours.' . $payslipItemId => ['required', 'numeric', 'gte:0', function($attribute, $value, $fail) use ($payslipItemId) {
                    $payslipItem = $this->getPayslipItem($payslipItemId);
                    $check = array_key_exists($payslipItem->id, $this->overtime);

                    if ($value > 8 && !$check) {
                        $fail('Overtime is not applicable.');
                    }
                }],
            ], $validations);
        }

        return $validations;
    }

    protected function validationAttributes()
    {
        $attributes = [];

        foreach ($this->payslipItemIds as $payslipItemId) {
            $attributes = array_merge([
                'hours.' . $payslipItemId => 'hours'
            ], $attributes);
        }

        return $attributes;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function payslipItemToSave(ModelsPayslipItem $payslipItem)
    {
        if ($payslipItem->is_approved == true) {
            $this->payslipItemId = $payslipItem->id;
            $this->updatePayslipItem('is_approved', false);

            $this->isToApprove = true;
            $this->isPayslipItemsApproved = false;
        }
    }

    public function updatedOvertime()
    {
        foreach ($this->overtime as $key => $value) {
            $payslipItem = $this->getPayslipItem($key);
            
            if ($value) {
                $this->hours[$payslipItem->id] = $payslipItem->dtr_total_hours > 8 ? $payslipItem->dtr_total_hours : $payslipItem->hours;
            } else {
                $this->hours[$payslipItem->id] = $payslipItem->hours > 8 ? 8 : round($payslipItem->hours, 2);
                unset($this->overtime[$payslipItem->id]);
            }
            
            $payslipItem->hours = $this->hours[$payslipItem->id];
            $payslipItem->save();

            if ($payslipItem->dtr_state) {
                $this->generatePayslipItemAmount($payslipItem);
            }

            $this->payslipItemToSave($payslipItem);
        }
    }

    public function updatedHours()
    {
        foreach ($this->hours as $key => $value) {
            $payslipItem = $this->getPayslipItem($key);

            if ($value != $payslipItem->hours) {
                $payslipItem->hours = $value;
                $payslipItem->save();

                $this->payslipItemToSave($payslipItem);

                if ($payslipItem->dtr_state) {
                    $this->generatePayslipItemAmount($payslipItem);
                }
            }
        }
    }

    public function getPayslipItem($payslipItemId)
    {
        return ModelsPayslipItem::find($payslipItemId);
    }

    public function checkPayslipItemsForApproval()
    {
        $payslip = Payslip::find($this->payslipId);
        $this->isToApprove = !$payslip->payslipItems->contains('dtr_state', null);
    }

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

        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        if ($payslipItem->dtr_total_hours <= 0
            && ($validatedData['selectedState'] == PayslipItemDtrState::PRESENT
            || $validatedData['selectedState'] == PayslipItemDtrState::HALF_DAY)) {
            $this->addError('selectedState', "Unable to set state. Employee doesn't have DTR.");
            return;
        }

        if (!$payslipItem->payslip->employee->employeeJob) {
            $this->addError('selectedState', "Unable to set state. Set job to employee.");
            return;
        }

        $employeeRate = $payslipItem->payslip->employee->employeeJob->employeeRate;
        if ($employeeRate->pay_type == PayType::HOURLY && $validatedData['selectedState'] == PayslipItemDtrState::HALF_DAY) {
            $this->addError('selectedState', "Half Day is not applicable to hourly rate.");
            return;
        }

        $this->updatePayslipItem('dtr_state', $validatedData['selectedState']);

        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        $this->generatePayslipItemAmount($payslipItem);

        $this->checkPayslipItemsForApproval();
        $this->closeStateModal();
    }

    public function detachState(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->dtr_state = null;
        $payslipItem->amount = null;
        $payslipItem->save();

        $this->payslipItemToSave($payslipItem);

        $this->checkPayslipItemsForApproval();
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
        
        $this->updatePayslipItem('employee_shift_holiday_id', $validatedData['selectedHoliday']);

        $this->closeAttachHolidayModal();
    }

    public function detachHoliday(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->employee_shift_holiday_id = null;
        $payslipItem->save();
        
        $this->payslipItemToSave($payslipItem);
    }
    
    public function updatePayslipItem($field, $value)
    {
        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        $payslipItem->setAttribute($field, $value)->save();
    }

    public function savePaylistItems(Payslip $payslip)
    {
        foreach ($payslip->payslipItems as $payslipItem) {
            $check = array_key_exists($payslipItem->id, $this->overtime);
            if ($check && $payslipItem->hours != $this->hours[$payslipItem->id]) {
                $payslipItem->hours = $this->hours[$payslipItem->id];
            }

            $payslipItem->is_approved = true;
            $payslipItem->save();
        }

        $payslip->amount = $payslip->payslipItems->sum('amount');
        $payslip->save();

        $this->isPayslipItemsApproved = true;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
        $payslip = Payslip::find ($this->payslipId);

        foreach ($payslip->payslipItems as $payslipItem) {
            array_push($this->payslipItemIds, $payslipItem->id);
            
            $hours = $payslipItem->hours == null ? $payslipItem->dtr_total_hours : $payslipItem->hours;

            $this->hours[$payslipItem->id] = $hours > 8 ? 8 : round($hours, 2);

            if ($payslipItem->hours > 8) {
                $this->overtime[$payslipItem->id] = true;
                $this->hours[$payslipItem->id] = round($payslipItem->hours, 2);
            }
        }
        
        $this->checkPayslipItemsForApproval();
        $this->isPayslipItemsApproved = !$payslip->payslipItems->contains('is_approved', false);
    }

    public function render()
    {
        $payslip = Payslip::find($this->payslipId);
        $payslipItems = $payslip->payslipItems()->orderBy('date_at')->get();
        
        $this->dtrStates = PayslipItemDtrState::getValues();
        
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
