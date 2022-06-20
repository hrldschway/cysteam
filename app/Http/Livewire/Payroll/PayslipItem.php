<?php

namespace App\Http\Livewire\Payroll;

use App\Enums\PayslipItemDtrState;
use App\Enums\PayType;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Models\DateTimeRecord;
use App\Models\EmployeeSchedule;
use App\Models\Payslip;
use App\Models\PayslipItem as ModelsPayslipItem;
use App\Traits\PayslipItemTrait;
use Illuminate\Support\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PayslipItem extends Component
{
    use LivewireAlert, WithPagination, PayslipItemTrait;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;
    public $payslipItemId;
    public $hasPayslipItems = false;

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

    public $showModal = false;
    public $employeeScheduleId;
    public $selectedShift;
    public $employeeShifts;

    public $employee_id, $employee_shift_id, $start_at, $end_at;

    protected function getListeners()
    {
        return [
            'savePayslip',
            'updatePayslipItem' => 'mount',
            'reloadPayslipItems' => '$refresh',
            'removeDTR',
            'refreshPayslipItem'
        ];
    }

    protected function rules()
    {
        $payroll = object_get($this->getPayslip(), 'payroll', null);

        $validations = [
            'employee_id' => ['bail', 'required'],
            'employee_shift_id' => ['bail', 'required'],
            'start_at' => ['bail', 'required', function ($attribute, $value, $fail) use ($payroll) {
                $startDate = Carbon::createFromFormat('Y-m-d', $value);
                if ($payroll->start_at) {
                    $payrollStartDate = Carbon::createFromFormat('Y-m-d', $payroll->start_at);
                    if ($startDate->lt($payrollStartDate)) {
                        $fail('The start date must in the date range of payroll.');
                    }
                }

                $hasSchedule = EmployeeSchedule::where('employee_id', $this->employee_id)
                    ->where('start_at', '<=', $this->start_at)
                    ->where('end_at', '>=', $this->start_at)->exists();

                if ($hasSchedule) {
                    $fail('The start date has a schedule assigned.');
                }
            }],
            'end_at' => ['bail', 'required', 'after_or_equal:start_at', function ($attribute, $value, $fail) use ($payroll) {
                $endDate = Carbon::createFromFormat('Y-m-d', $value);
                if ($payroll->end_at) {
                    $payrollEndDate = Carbon::createFromFormat('Y-m-d', $payroll->end_at);
                    if ($endDate->gt($payrollEndDate)) {
                        $fail('The end date must be less than or equal to payroll end date.');
                    }
                }

                $hasSchedule = EmployeeSchedule::where('employee_id', $this->employee_id)
                    ->where('start_at', '<=', $this->end_at)
                    ->where('end_at', '>=', $this->end_at)->exists();
                if ($hasSchedule) {
                    $fail('The end date has a schedule assigned.');
                }
            }],
        ];

        foreach ($this->payslipItemIds as $payslipItemId) {
            $validations = array_merge([
                'hours.' . $payslipItemId => ['required', 'numeric', 'gte:0'],
            ], $validations);
        }

        return $validations;
    }

    protected function validationAttributes()
    {
        $attributes = [
            'employee_shift_id' => 'employee shift'
        ];

        foreach ($this->payslipItemIds as $payslipItemId) {
            $attributes = array_merge([
                'hours.' . $payslipItemId => 'hours'
            ], $attributes);
        }

        return $attributes;
    }

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date must be a date the same or after to start date.'
        ];
    }

    protected function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    protected function getPayslipItemQuery()
    {
        $payslip = $this->getPayslip();
        return $payslip->payslipItems()->orderBy('date_at');
    }

    protected function getPaginatedPayslipItems()
    {
        return $this->getPayslipItemQuery()->paginate();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function refreshPayslipItem()
    {
        $refresh;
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

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployeeShifts();
        $this->showModal = true;
    }

    private function resetForm()
    {
        $payslip = $this->getPayslip();
        $payroll = $payslip->payroll;
        $this->start_at = $payroll->start_at;
        $this->end_at = $payroll->end_at;

        $this->reset([
            'employee_shift_id',
            'selectedShift',
            'employeeScheduleId',
            'employeeShifts'
        ]);
    }

    public function getEmployeeShifts()
    {
        $this->dispatchBrowserEvent('load-shifts');
    }

    public function closeCreateModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        $employeeSchedule = EmployeeSchedule::updateOrCreate(['id' => $this->employeeScheduleId], [
            'employee_id' => $validated['employee_id'],
            'employee_shift_id' => $validated['employee_shift_id'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        $employee = $employeeSchedule->employee;

        if ($employee->payslips()->exists()) {
            $payslip = $employee->payslips()->whereHas('payroll', function ($query) use ($employeeSchedule) {
                $query->whereDate('start_at', '<=', $employeeSchedule->start_at)
                    ->whereDate('end_at', '>=', $employeeSchedule->end_at)
                    ->where('is_submitted', false);
            })->where('is_done', false)
                ->latest()->first();

            if ($payslip) {
                $this->checkPayslipItems($payslip, $employeeSchedule);
                $this->createPayslipItem($payslip, $employeeSchedule);
            }
        }

        session()->flash('message', $this->employeeScheduleId ? 'Employee Schedule was updated.' : 'Employee Schedule was created.');

        $this->closeCreateModal();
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
            ],
            [
                'selectedOvertime.required' => 'The :attribute cannot be empty.',
                'selectedOvertime.exists' => 'The :attribute does not exist.',
                'approvedOvertimeHours.numeric' => 'The :attribute must be a number.',
            ],
            [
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
        if (
            $payslipItem->dtr_total_hours <= 0
            && ($validatedData['selectedState'] == PayslipItemDtrState::PRESENT
                || $validatedData['selectedState'] == PayslipItemDtrState::HALF_DAY)
        ) {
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

    public function confirmRemoveDTR(ModelsPayslipItem $payslipItem, DateTimeRecord $dateTimeRecord)
    {
        if ($dateTimeRecord) {
            $this->alert('info', 'Are you sure?', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => 'Do you really want to remove DTR?',
                'showConfirmButton' => true,
                'onConfirmed' => 'removeDTR',
                'showCancelButton' => true,
                'onDismissed' => '',
                'confirmButtonText' => 'Yes',
                'data' => ['payslipItem' => $payslipItem->id, 'dateTimeRecord' => $dateTimeRecord->id,]
            ]);
        } else {
            $this->alert('error', 'Cannot Remove DTR', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The selected DTR is not attached to employee.',
            ]);
        }
    }

    public function removeDTR($data)
    {
        try {
            $payslipItem = ModelsPayslipItem::find($data['data']['payslipItem']);
            $dateTimeRecord = DateTimeRecord::find($data['data']['dateTimeRecord']);
            $dtrHours = AttributeAccessor::divnum(Carbon::parse($dateTimeRecord->end_at)
                ->diffInMinutes(Carbon::parse($dateTimeRecord->start_at)), 60);
            $dateTimeRecord->delete();

            $payslipItem->hours -= $dtrHours ? $dtrHours : null;
            if ($payslipItem->hours < 0) {
                $payslipItem->hours = null;
            }
            $payslipItem->start_at = object_get($payslipItem->date_time_records->sortBy('start_at')->first(), 'start_at', null);
            $payslipItem->end_at = object_get($payslipItem->date_time_records->sortByDesc('start_at')->first(), 'end_at', null);
            if (!$payslipItem->hours) {
                $payslipItem->dtr_state = PayslipItemDtrState::ABSENT;
                $payslipItem->amount = null;
                $payslipItem->employee_shift_holiday_id = null;
                $payslipItem->overtime_id = null;
                $payslipItem->approved_overtime_hours = null;
                $payslipItem->is_night_differential = false;
                $payslipItem->is_approved = false;
                unset($this->overtimeHours[$payslipItem->id]);
            }
            $payslipItem->save();

            $this->emit('updatePayslipItem', $this->payslipId);
            $this->generatePayslipItemAmount($payslipItem);
            $this->emit('reloadPayslipItems');
            $this->emitUp('refreshPayslip');

            $this->alert('success', 'DTR Removed', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The DTR has been removed.',
            ]);

        } catch (\Throwable $th) {
            $this->alert('error', 'Failed Removing DTR.', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The DTR was already removed or does not exists.',
            ]);
        }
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

        if (
            !$payslip->payslipItems()->where('is_approved', false)->count()
            && !$payslip->payslipDeductions()->where('is_deducted', false)->count()
            && $markAsDone
        ) {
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
        $this->hasPayslipItems = $this->getPayslipItemQuery()->exists();

        foreach ($this->getPayslipItemQuery()->get() as $payslipItem) {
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

        $this->dtrStates = PayslipItemDtrState::getValues();
        $payslip = $this->getPayslip();
        $payroll = $payslip->payroll;
        $this->employee_id = $payslip->employee_id;
        $this->start_at = $payroll->start_at;
        $this->end_at = $payroll->end_at;
        $this->checkPayslipItemsForApproval();
    }

    public function render()
    {
        $payslip = $this->getPayslip();
        $payslipItems = $this->getPaginatedPayslipItems();
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
