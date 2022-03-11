<?php

namespace App\Http\Livewire\Payroll;

use App\Models\EmployeeShiftHoliday;
use App\Models\Payroll;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Holidays extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public $search;
    public $payrollId;
    public $isAttachHolidayModal = false;
    public $selectedHoliday, $selectedDate, $startDate, $endDate;

    protected function rules()
    {
        return [
            'selectedHoliday' => ['required', 'exists:employee_shift_holidays,id'],
            'selectedDate' => ['required', 'date', 'after_or_equal:startDate', 'before_or_equal:endDate'],
        ];
    }

    protected function messages()
    {
        return  [
            'selectedDate.after_or_equal' => "The :attribute must be a date after or equal to " . Carbon::parse($this->startDate)->format('F j, Y') . " .",
            'selectedDate.before_or_equal' => "The :attribute must be a date after or equal to " . Carbon::parse($this->endDate)->format('F j, Y') . " ."
        ];
    }

    protected $validationAttributes = [
        'selectedHoliday' => 'holiday',
        'selectedDate' => 'date',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openAttachHolidayModal()
    {
        $this->reset('isAttachHolidayModal');
        $this->isAttachHolidayModal = true;
    }

    public function closeAttachHolidayModal()
    {
        $this->isAttachHolidayModal = false;

        if ($this->selectedHoliday) {
            $this->dispatchBrowserEvent('reset-selected-holiday');
        }

        $this->reset(['selectedHoliday', 'selectedDate']);
    }

    public function attachHoliday()
    {
        $this->validate();

        $payroll = $this->getPayroll();
        
        if ($payroll->employeeShiftHolidays->contains($this->validate()['selectedHoliday'])) {
            $this->addError('selectedHoliday', "Holiday already exists.");
            return;
        }

        $payroll->employeeShiftHolidays()->attach($this->validate()['selectedHoliday'], ['date' => $this->validate()['selectedDate']]);

        $this->closeAttachHolidayModal();
    }

    public function confirmDetachHoliday($employeeShiftHolidayId)
    {
        $this->dispatchBrowserEvent('swal:confirmDetachHoliday', ['employeeShiftHolidayId' => $employeeShiftHolidayId]);
    }

    public function confirmRemoveHoliday(EmployeeShiftHoliday $employeeShiftHoliday)
    {
        $employeeShiftHoliday->payrolls()->detach($this->payrollId);
    }

    public function getPayroll()
    {
        return Payroll::find($this->payrollId);
    }

    public function mount($payrollId)
    {
        $this->payrollId = $payrollId;
        $payroll = $this->getPayroll();

        $this->startDate = $payroll->start_at;
        $this->endDate = $payroll->end_at;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $payroll = $this->getPayroll();
        $employeeShiftHolidays = $payroll->employeeShiftHolidays()
            ->searchEmployeeShiftHolidays($this->search)
            ->paginate();

        return view('livewire.payroll.holidays', compact('payroll', 'employeeShiftHolidays'));
    }
}
