<?php

namespace App\Http\Livewire\Employee;

use App\Enums\PayslipItemDtrState;
use App\Models\Employee;
use App\Models\DateTimeRecord as DateTimeRecordModel;
use App\Models\PayslipItem;
use App\Traits\PayslipItemTrait;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DateTimeRecord extends Component
{
    use WithPagination, PayslipItemTrait;

    protected $paginationTheme = 'bootstrap';

    public $isModal = false;

    public $dateTimeRecordId;

    public $employeeId;

    public $employee_id, $start_at, $end_at, $remarks, $date_at;
    public $startDate, $endDate, $filter;

    protected function rules()
    {
        return [
            'employee_id' => ['bail', 'required'],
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
            'dateTimeRecordId',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($dateTimeRecordId)
    {
        $dateTimeRecord = DateTimeRecordModel::find($dateTimeRecordId);
        $this->dateTimeRecordId = $dateTimeRecordId;

        $this->employee_id = $dateTimeRecord->employee_id;
        $this->start_at = Carbon::parse($dateTimeRecord->start_at)->format('Y-m-d\TH:i');
        $this->end_at = Carbon::parse($dateTimeRecord->end_at)->format('Y-m-d\TH:i');
        $this->remarks = $dateTimeRecord->remarks;
        $this->date_at = $dateTimeRecord->date_at;

        $this->isModal = true;
    }

    public function updatePayslipItem(Employee $employee, $dateAt, PayslipItem $payslipItem, $isDelete = false)
    {
        $dateTimeRecords = $employee->dateTimeRecords()->whereDate('date_at', $dateAt)->get();
        $totalHours = 0;

        foreach ($dateTimeRecords as $dateTimeRecord) {
            $start = Carbon::parse($dateTimeRecord->start_at);
            $end = Carbon::parse($dateTimeRecord->end_at);

            $hours = $start->diff($end)->format('%H:%I');
            $time = explode(":", $hours);

            $totalHours += $time[0] + ($time[1]/60);
        }
        
        $payslipItem->start_at = $dateTimeRecords->isNotEmpty() ? date("H:i:s",strtotime($dateTimeRecords->first()->start_at)) : null;
        $payslipItem->end_at = $dateTimeRecords->isNotEmpty() ? date("H:i:s",strtotime($dateTimeRecords->last()->end_at)) : null;
        $payslipItem->hours = $dateTimeRecords->isNotEmpty() ? $totalHours : null;

        if ($payslipItem->hours > 8) $payslipItem->hours = 8;

        $payslipItem->dtr_state = PayslipItemDtrState::PRESENT;

        if ($isDelete) {
            $payslipItem->employee_shift_holiday_id = null;
            $payslipItem->dtr_state = PayslipItemDtrState::ABSENT;
            $payslipItem->amount = null;
        }
        
        $payslipItem->is_approved = false;
        $payslipItem->save();

        $this->generatePayslipItemAmount($payslipItem);

        $payroll = $payslipItem->payslip->payroll;

        if ($payroll->payrollHolidays->isNotEmpty()) {
            foreach ($payroll->payrollHolidays as $payrollHoliday) {
                $this->attachHolidayToPayslipItem($payroll, $payrollHoliday);
            }
        }
    }

    public function store()
    {
        $validated = $this->validate();

        $dtr = DateTimeRecordModel::firstOrNew(
            ['id' => $this->dateTimeRecordId],
            ['employee_id' => $validated['employee_id']],
        );

        $dtr->employee_id = $validated['employee_id'];
        $dtr->start_at = $validated['start_at'];
        $dtr->end_at = $validated['end_at'];
        $dtr->remarks = $validated['remarks'];
        $dtr->date_at = $validated['date_at'];

        if (!$dtr->date_at) {
            $dtr->date_at = Carbon::parse(today())->format('Y-m-d');
        }

        $dtr->save();

        $employee = $dtr->employee;

        if ($employee->payslips->isNotEmpty()) {
            $dateAt = Carbon::parse($dtr->start_at)->format('Y-m-d');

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

        session()->flash('message', $this->dateTimeRecordId ? 'DTR was updated.' : 'DTR was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($dateTimeRecordId)
    {
        session()->flash('message', 'DTR was deleted!');
        
        $dateTimeRecord = DateTimeRecordModel::find($dateTimeRecordId);

        $dateAt = Carbon::parse($dateTimeRecord->start_at)->format('Y-m-d');
        $employee = $dateTimeRecord->employee;

        $dateTimeRecord->delete();
        
        if ($employee->payslips->isNotEmpty()) {
            $payslip = $employee->payslips()
                ->whereHas('payroll', function ($query) use ($dateAt) {
                    $query->whereDate('start_at', '<=', $dateAt)
                    ->whereDate('end_at', '>=', $dateAt);
                })->where('is_done', false)->latest()->first();

            if ($payslip) {
                $payslipItem = PayslipItem::where('payslip_id', $payslip->id)
                    ->whereDate('date_at', $dateAt)
                    ->first();
                    
                $this->updatePayslipItem($employee, $dateAt, $payslipItem, true);
            }
        }
    }

    public function confirm($dateTimeRecordId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['dateTimeRecordId' => $dateTimeRecordId]);
    }

    public function getDateTimeRecords()
    {
        $employee = Employee::find($this->employeeId);
        $dateTimeRecords = $employee->dateTimeRecords();

        if ($this->startDate && $this->endDate) {
            $dateTimeRecords->whereDate('date_at', '>=', $this->startDate)
                ->whereDate('date_at', '<=', $this->endDate);
        }

        if ($this->filter == 'currentMonth') {
            $dateTimeRecords->whereMonth('date_at', date('m'));
        }

        return $dateTimeRecords->orderBy('start_at')->paginate();
    }

    public function mount($employeeId)
    {
        $this->employee_id = $employeeId;

        $this->startDate = request()->start ?? null;
        $this->endDate = request()->end ?? null;
        $this->filter = request()->filter ?? null;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render(Employee $employee)
    {
        $employee = Employee::find($this->employeeId);

        $dateTimeRecords = $this->getDateTimeRecords();

        return view('livewire.employee.date-time-record', compact('dateTimeRecords', 'employee'));
    }
}
