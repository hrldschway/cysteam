<?php

namespace App\Http\Livewire\Modal\Payslip;

use App\Models\DateTimeRecord;
use App\Models\Employee;
use App\Models\Payslip;
use App\Traits\DateTimeRecordTrait;
use Carbon\Carbon;
use LivewireUI\Modal\ModalComponent;

class AddDtr extends ModalComponent
{
    use DateTimeRecordTrait;

    public $payslipId, $employeeId;
    public $startDate, $endDate;
    
    public $start_at, $end_at, $remarks, $date_at;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'start_at' => ['bail', 'required'],
            'end_at' => ['bail', 'required', 'after_or_equal:start_at'],
            'date_at' => ['nullable'],
            'remarks' => ['nullable'],
        ];
    }

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date must be a date after or equal to start date.'
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'start_at',
            'end_at',
            'remarks',
            'date_at',
            'isButtonEnabled'
        ]);
    }

    public function validateDates($dtrStart, $dtrEnd)
    {
        $payslip = Payslip::find($this->payslipId);

        if ($dtrStart < $payslip->payroll->start_at) {
            $this->validate([
                'start_at' => 'after_or_equal:' . $this->startDate
            ]);
        }

        if ($dtrStart > $payslip->payroll->end_at) {
            $this->validate([
                'start_at' => 'before_or_equal:' . $this->endDate
            ]);
        }

        if ($dtrEnd > $this->endDate) {
            $this->validate([
                'end_at' => 'before_or_equal:' . $this->endDate
            ]);
        }
    }

    public function saveDtr()
    {
        $this->validate();

        $dtrStart = Carbon::parse($this->validate()['start_at'])->format('Y-m-d');
        $dtrEnd = Carbon::parse($this->validate()['end_at'])->format('Y-m-d');
        $dateAt = null;

        if ($this->validate()['date_at']) {
            $dateAt = $this->validate()['date_at'];
        }

        $this->validateDates($dtrStart, $dtrEnd, $dateAt);

        if ((!$dateAt && $dtrStart != Carbon::parse(today())->format('Y-m-d')) || $dateAt <> $dtrStart) {
            $this->addError('date_at', 'The date field should be equal to start date.');
            return;
        }

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $dateTimeRecord = new DateTimeRecord($this->validate());
        $dateTimeRecord->employee_id = $this->employeeId;

        if (!$dateAt) {
            $dateTimeRecord->date_at = Carbon::parse(today())->format('Y-m-d');
        }

        $dateTimeRecord->save();
        
        $employee = Employee::find($this->employeeId);

        if ($employee->payslips->isNotEmpty()) {
            $dateAt = Carbon::parse($dateTimeRecord->start_at)->format('Y-m-d');

            $employeeSchedule = $employee->employeeSchedules()
                ->whereHas('payslipItems', function ($query) use ($dateAt) {
                    $query->whereHas('payslip', function ($query) {
                        $query->where('is_done', false);
                    })->whereDate('date_at', $dateAt);
                })->first();

            if ($employeeSchedule) {
                $payslipItem = $employeeSchedule->payslipItems()->whereDate('date_at', $dateAt)->first();

                $this->updatePayslipItem($employee, $dateAt, $payslipItem);
            }
        }

        $this->emit('updatePayslipItem', $this->payslipId);
        $this->emit('reloadPayslipItems');

        $this->closeModal();
    }

    public function closeAddDtrModal()
    {
        $this->closeModal();
    }
    public static function closeModalOnEscape(): bool
    {
        return false;
    }

    public static function closeModalOnClickAway(): bool
    {
        return false;
    }

    public function mount($payslipId)
    {
        $this->resetForm();

        $this->payslipId = $payslipId;
        $payslip = Payslip::find($this->payslipId);
        $payslip->is_done = false;
        $payslip->save();

        $this->startDate = $payslip->payroll->start_at;
        $this->endDate = $payslip->payroll->end_at;

        $this->employeeId = $payslip->employee->id;
    }

    public function render()
    {
        return view('livewire.modal.payslip.add-dtr');
    }
}
