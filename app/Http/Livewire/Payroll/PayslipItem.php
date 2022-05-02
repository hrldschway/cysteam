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

    public $payslipItemIds = [];
    public $hours = [];
    public $isPayslipItemsApproved = false;

    public $isAttachOvertimeModal = false;
    public $selectedOvertime;
    public $approvedOvertimeHours;
    public $overtimeHours = [];

    public $saveButtonEnabled = true;

    protected function getListeners()
    {
        return [
            'savePayslip',
            'updatePayslipItem' => 'mount',
            'reloadPayslipItems' => '$refresh',
        ];
    }

    protected function rules()
    {
        $validations = [];

        foreach ($this->payslipItemIds as $payslipItemId) {
            $validations = array_merge([
                'hours.' . $payslipItemId => ['required', 'numeric', 'gte:0'],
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
            }
        }
    }

    // Get Payslip Item
    public function getPayslipItem($payslipItemId)
    {
        return ModelsPayslipItem::find($payslipItemId);
    }

    
    public function enableSavePayslipButton()
    {
        $this->saveButtonEnabled = true;

        $payslip = Payslip::find($this->payslipId);
        
        $this->isPayslipItemsApproved = !$payslip->payslipItems->contains('is_approved', false);
        $isDeductionsDeducted = !$payslip->payslipDeductions->contains('is_deducted', false);

        if ($this->isPayslipItemsApproved && $isDeductionsDeducted && $payslip->is_done) {
            $this->saveButtonEnabled = false;
        }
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
        $this->enableSavePayslipButton();
        
        $this->emit('updatePayslipDetails');
    }

    /**
     * Open Attach Overtime modal.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function openAttachOvertimeModal(ModelsPayslipItem $payslipItem)
    {
        $this->reset(['payslipItemId', 'isAttachOvertimeModal', 'selectedOvertime', 'approvedOvertimeHours']);
        $this->payslipItemId = $payslipItem->id;

        if ($payslipItem->dtr_total_hours > 8) {
            $this->approvedOvertimeHours = round($payslipItem->dtr_total_hours - 8, 2);
        }

        $this->isAttachOvertimeModal = true;
    }

    /**
     * Close Overtime Modal.
     *
     * @return void
     */
    public function closeOvertimeModal()
    {
        if ($this->selectedOvertime) {
            $this->dispatchBrowserEvent('reset-selected-overtime');
        }

        $this->reset(['payslipItemId', 'selectedOvertime', 'approvedOvertimeHours']);
        $this->isAttachOvertimeModal = false;
    }

    /**
     * Attach Overtime.
     *
     * @return void
     */
    public function attachOvertime()
    {
        $validatedData = $this->validate(
            [
                'selectedOvertime' => 'required|exists:overtimes,id',
                'approvedOvertimeHours' => 'nullable|numeric',
            ], [
                'selectedOvertime.required' => 'The :attribute cannot be empty.',
                'selectedOvertime.exists' => 'The :attribute does not exist.',
                'approvedOvertimeHours.numeric' => 'The :attribute must be a number.',
            ], [
                'selectedOvertime' => 'overtime',
                'approvedOvertimeHours' => 'approved overtime hours',
            ]
        );

        $payslipItem = $this->getPayslipItem($this->payslipItemId);

        $this->updatePayslipItem('overtime_id', $validatedData['selectedOvertime']);
        if ($validatedData['approvedOvertimeHours']) {
            $this->updatePayslipItem('approved_overtime_hours', $validatedData['approvedOvertimeHours']);
            
            $this->overtimeHours[$payslipItem->id] = round($validatedData['approvedOvertimeHours'], 2);
        }

        $this->generatePayslipItemAmount($payslipItem);

        $this->updatePayslipItem('is_approved', false);
        $this->checkPayslipItemsForApproval();

        $this->closeOvertimeModal();
    }

    /**
     * Detach Overtime.
     *
     * @param ModelsPayslipItem $payslipItem
     * @return void
     */
    public function detachOvertime(ModelsPayslipItem $payslipItem)
    {
        $payslipItem->update([
            'overtime_id' => null,
            'approved_overtime_hours' => null,
        ]);

        if ($payslipItem->dtr_total_hours > 8) {
            $this->overtimeHours[$payslipItem->id] = round($payslipItem->dtr_total_hours - 8, 2);
        }

        $this->generatePayslipItemAmount($payslipItem);
        $this->payslipItemToSave($payslipItem);
    }

    /**
     * Update payslip amount for night differential.
     *
     * @param ModelsPayslipItem $payslipItem
     * @param [type] $value
     * @return void
     */
    public function updateNightDifferential(ModelsPayslipItem $payslipItem, $value)
    {
        $payslipItem->is_night_differential = $value;
        $payslipItem->save();

        $this->generatePayslipItemAmount($payslipItem);
        $this->payslipItemToSave($payslipItem);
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
        $payslipItem->amount = null;
        $payslipItem->save();

        $this->payslipItemToSave($payslipItem);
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
    public function savePayslip(Payslip $payslip, $markAsDone = false)
    {
        foreach ($payslip->payslipItems as $payslipItem) {
            $check = $payslipItem->overtime;

            if (!$check && $payslipItem->hours > 8) {
                $this->addError('hours.' . $payslipItem->id, "Overtime is not applicable.");
                return;
            }

            if ($check && $payslipItem->hours != $this->hours[$payslipItem->id]) {
                $payslipItem->hours = $this->hours[$payslipItem->id];
            }

            $payslipItem->is_approved = $payslipItem->dtr_state ? true : false;
            $payslipItem->save();

            $this->generatePayslipItemAmount($payslipItem);
        }

        $payroll = $payslip->payroll;
        $payroll->amount = $payroll->payslips->sum('amount');
        $payroll->save();

        if (!$payslip->payslipItems()->where('is_approved', false)->count()
            && !$payslip->payslipDeductions()->where('is_deducted', false)->count()
            && $markAsDone) {
            $payslip->is_done = true;
            $payslip->save();
        }

        $this->checkPayslipItemsForApproval();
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

            if ($payslipItem->dtr_total_hours > 8) {
                $this->overtimeHours[$payslipItem->id] = round($payslipItem->dtr_total_hours - 8, 2);
            }

            if ($payslipItem->approved_overtime_hours) {
                $this->overtimeHours[$payslipItem->id] = round($payslipItem->approved_overtime_hours, 2);
            }

            $this->hours[$payslipItem->id] = $hours > 8 ? 8 : round($hours, 2);

            if ($payslipItem->hours > 8) {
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
