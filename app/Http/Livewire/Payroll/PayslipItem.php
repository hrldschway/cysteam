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

    /**
     * Update Overtime.
     *
     * @return void
     */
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

            if ($payslipItem->employee_shift_holiday_id) {
                $this->calculateHolidayRate($payslipItem);
            }

            $this->payslipItemToSave($payslipItem);
        }
    }

    /**
     * Update Hours.
     *
     * @return void
     */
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

                if ($payslipItem->employee_shift_holiday_id) {
                    $this->calculateHolidayRate($payslipItem);
                }
            }
        }
    }

    // Get Payslip Item
    public function getPayslipItem($payslipItemId)
    {
        return ModelsPayslipItem::find($payslipItemId);
    }

    /**
     * Update Payslip Item is_approve to false.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function payslipItemToSave(ModelsPayslipItem $payslipItem)
    {
        if ($payslipItem->is_approved == true) {
            $this->payslipItemId = $payslipItem->id;
            $this->updatePayslipItem('is_approved', false);

            $this->checkPayslipItemsForApproval();
        }
    }

    /**
     * Check Payslip Items for Approval.
     *
     * @return void
     */
    public function checkPayslipItemsForApproval()
    {
        $payslip = Payslip::find($this->payslipId);
        $this->isPayslipItemsApproved = !$payslip->payslipItems->contains('is_approved', false);

        if (!$this->isPayslipItemsApproved && $payslip->is_done) {
            $payslip->is_done = false;
            $payslip->save();
        }
    }

    /**
     * Open Set State Modal.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function openSetStateModal(ModelsPayslipItem $payslipItem)
    {
        $this->reset(['payslipItemId', 'isSetStateModal', 'selectedState']);
        $this->payslipItemId = $payslipItem->id;
        $this->isSetStateModal = true;
    }

    /**
     * Close State Modal.
     *
     * @return void
     */
    public function closeStateModal()
    {
        if ($this->selectedState) {
            $this->dispatchBrowserEvent('reset-selected-state');
        }

        $this->reset(['payslipItemId', 'selectedState']);
        $this->isSetStateModal = false;
    }

    /**
     * Attach State to Payslip Item.
     *
     * @return void
     */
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

        $this->updatePayslipItem('is_approved', false);
        $this->checkPayslipItemsForApproval();

        $this->closeStateModal();
    }

    /**
     * Detach State from Payslip Item.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function detachState(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->dtr_state = null;
        $payslipItem->employee_shift_holiday_id = null;
        $payslipItem->amount = null;
        $payslipItem->save();

        $this->payslipItemToSave($payslipItem);
        $this->checkPayslipItemsForApproval();
    }

    /**
     * Open Attach Holiday Modal.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function openAttachHolidayModal(ModelsPayslipItem $payslipItem)
    {
        $this->reset(['payslipItemId', 'isAttachHolidayModal', 'selectedHoliday']);
        $this->payslipItemId = $payslipItem->id;
        $this->isAttachHolidayModal = true;
    }

    /**
     * Close Attach Holiday Modal.
     *
     * @return void
     */
    public function closeAttachHolidayModal()
    {
        if ($this->selectedHoliday) {
            $this->dispatchBrowserEvent('reset-selected-holiday');
        }

        $this->reset(['payslipItemId', 'selectedHoliday']);
        $this->isAttachHolidayModal = false;
    }

    /**
     * Attach Holiday to Payslip Item.
     *
     * @return void
     */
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

        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        if (!$payslipItem->dtr_state) {
            $this->addError('selectedHoliday', "Unable to attach holiday. Set state.");
            return;
        }

        if ($payslipItem->dtr_state != PayslipItemDtrState::PRESENT && $payslipItem->dtr_state != PayslipItemDtrState::HALF_DAY) {
            $this->addError('selectedHoliday', "Unable to attach holiday. Not applicable to current state.");
            return;
        }

        $this->updatePayslipItem('employee_shift_holiday_id', $validatedData['selectedHoliday']);

        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        $this->calculateHolidayRate($payslipItem);
        $this->updatePayslipItem('is_approved', false);
        $this->checkPayslipItemsForApproval();

        $this->closeAttachHolidayModal();
    }

    /**
     * Detach Holiday from Payslip Item.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function detachHoliday(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->employee_shift_holiday_id = null;
        $payslipItem->save();

        $this->generatePayslipItemAmount($payslipItem);
        
        $this->payslipItemToSave($payslipItem);
        $this->checkPayslipItemsForApproval();
    }
    
    // Update Payslip Item.
    public function updatePayslipItem($field, $value)
    {
        $payslipItem = $this->getPayslipItem($this->payslipItemId);
        $payslipItem->setAttribute($field, $value)->save();
    }

    /**
     * Save Payslip Items.
     *
     * @param Payslip $payslip
     * @return void
     */
    public function savePaylistItems(Payslip $payslip)
    {
        foreach ($payslip->payslipItems as $payslipItem) {
            $check = array_key_exists($payslipItem->id, $this->overtime);
            if ($check && $payslipItem->hours != $this->hours[$payslipItem->id]) {
                $payslipItem->hours = $this->hours[$payslipItem->id];
            }

            $payslipItem->is_approved = $payslipItem->dtr_state ? true : false;
            $payslipItem->save();
        }

        $payslip->amount = $payslip->payslipItems->sum('amount');

        $payslip->save();

        $payroll = $payslip->payroll;
        $payroll->amount = $payroll->payslips->sum('amount');
        $payroll->save();

        $this->checkPayslipItemsForApproval();

        if (!$payslip->payslipItems()->where('is_approved', false)->count()) {
            $payslip->is_done = true;
            $payslip->save();
        }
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
    }

    public function render()
    {
        $payslip = Payslip::find($this->payslipId);
        $payslipItems = $payslip->payslipItems()->orderBy('date_at')->get();
        
        $this->dtrStates = PayslipItemDtrState::getValues();
        
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
