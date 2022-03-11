<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payroll;
use App\Models\PayrollHoliday;
use App\Traits\PayslipItemTrait;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Holidays extends Component
{
    use WithPagination, PayslipItemTrait;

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

        if ($payroll->payrollHolidays->contains('date', $this->validate()['selectedDate'])) {
            $this->addError('selectedDate', "Holiday already exists on "  . Carbon::parse($this->validate()['selectedDate'])->format('F j, Y') . " .");
            return;
        }

        $payrollHoliday = new PayrollHoliday();
        $payrollHoliday->payroll_id = $payroll->id;
        $payrollHoliday->employee_shift_holiday_id = $this->validate()['selectedHoliday'];
        $payrollHoliday->date = $this->validate()['selectedDate'];
        $payrollHoliday->save();

        if ($payroll->payslips->isNotEmpty()) {
            foreach ($payroll->payslips as $payslip) {
                $payslipItems = $payslip->payslipItems()->where('date_at', $payrollHoliday->date)->get();
                
                foreach ($payslipItems as $payslipItem) {
                    $payslipItem->update([
                        'employee_shift_holiday_id' => $payrollHoliday->employeeShiftHoliday->id,
                        'is_approved' => false,
                    ]);

                    $this->calculateHolidayRate($payslipItem);
                }
            }
        }

        session()->flash('message', 'Payroll Holiday was added!');
        $this->closeAttachHolidayModal();
    }

    public function confirmDetachHoliday($payrollHolidayId)
    {
        $this->dispatchBrowserEvent('swal:confirmDetachHoliday', ['payrollHolidayId' => $payrollHolidayId]);
    }

    public function confirmRemoveHoliday(PayrollHoliday $payrollHoliday)
    {
        $payrollHoliday->delete();
        session()->flash('message', 'Payroll Holiday was removed!');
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

        $payrollHolidays = $payroll->payrollHolidays()
            ->searchPayrollHolidays($this->search)
            ->orderBy('date')
            ->paginate();

        return view('livewire.payroll.holidays', compact('payroll', 'payrollHolidays'));
    }
}
