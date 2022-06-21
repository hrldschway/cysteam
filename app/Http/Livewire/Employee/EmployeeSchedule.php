<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Models\EmployeeSchedule as EmployeeScheduleModel;
use App\Models\EmployeeShift;
use App\Traits\PayslipItemTrait;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeSchedule extends Component
{
    use WithPagination, PayslipItemTrait;

    protected $paginationTheme = 'bootstrap';
    
    public $isModal = false;
    public $employeeScheduleId;
    public $selectedShift;
    public $employeeShifts;

    public $employee_id, $employee_shift_id, $start_at, $end_at;

    public $search;

    public $startDate, $endDate, $filter;

    public $isButtonEnabled = true;

    protected function rules()
    {       
        return [
            'employee_id' => ['bail', 'required'],
            'employee_shift_id' => ['bail', 'required'],
            'start_at' => ['bail', 'required', function($attribute, $value, $fail) {
                $latestEmployeeSchedule = EmployeeScheduleModel::where('employee_id', $this->employee_id)
                    ->latest()->first();
                if($latestEmployeeSchedule && !$this->employeeScheduleId) {
                    $endAt = Carbon::createFromFormat('Y-m-d', $latestEmployeeSchedule->end_at);
                    $startAt = Carbon::createFromFormat('Y-m-d', $this->start_at);
                    if($endAt->gt($startAt)) {
                        $fail('The start date must be after the end date of the previous schedule.');
                    }
                }
            }],
            'end_at' => ['bail', 'required', 'after_or_equal:start_at'],
        ];
    }

    public function messages()
    {
        return [
            'end_at.after_or_equal' => 'The end date must be a date the same or after to start date.'
        ];
    }

    protected $validationAttributes = [
        'employee_shift_id' => 'employee shift'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'employee_shift_id',
            'start_at',
            'end_at',
            'selectedShift',
            'employeeScheduleId',
            'employeeShifts',
            'isButtonEnabled',
        ]);
    }
    
    public function getEmployeeShifts()
    {
        $this->dispatchBrowserEvent('load-shifts');
    }
    
    public function updateSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployeeShifts();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->employee_shift_id) {
            $this->dispatchBrowserEvent('reset-selected-employee-shift');
        }

        $this->isModal = false;
        $this->resetForm();
    }

    public function getEmployeeSchedules()
    {
        $employee = Employee::find($this->employee_id);
        $this->employee_id = $employee->id;

        $employeeSchedules = $employee->employeeSchedules();

        if ($this->startDate && $this->endDate) {
            $employeeSchedules->whereDate('start_at', '>=', $this->startDate)
                ->whereDate('start_at', '<=', $this->endDate);
        }

         if ($this->filter == 'currentMonth') {
            $employeeSchedules->whereMonth('start_at', date('m'));
        }

        return $employeeSchedules->searchEmployeeSchedules($this->search)->latest()->paginate();
    }

    public function openEditModal($employeeScheduleId)
    {
        $this->reset('isButtonEnabled');

        $employeeSchedule = EmployeeScheduleModel::find($employeeScheduleId);
        $this->employeeScheduleId = $employeeScheduleId;

        $this->employee_id = $employeeSchedule->employee_id;
        $this->employee_shift_id = $employeeSchedule->employee_shift_id;
        $this->start_at = Carbon::parse($employeeSchedule->start_at)->format('Y-m-d');
        $this->end_at = Carbon::parse($employeeSchedule->end_at)->format('Y-m-d');

        $employeeShift = EmployeeShift::find($employeeSchedule->employeeShift->id);
        $this->selectedShift = $employeeShift->title;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $employeeSchedule = EmployeeScheduleModel::updateOrCreate(['id' => $this->employeeScheduleId], [
            'employee_id' => $validated['employee_id'],
            'employee_shift_id' => $validated['employee_shift_id'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        $employee = $employeeSchedule->employee;

        if ($employee->payslips->isNotEmpty()) {
            $payslip = $employee->payslips()->whereHas('payroll', function ($query) use ($employeeSchedule) {
                    $query->whereDate('start_at', '<=',$employeeSchedule->start_at)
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

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function confirmDelete($employeeScheduleId)
    {
        session()->flash('message', 'Employee Schedule was deleted!');

        $employeeSchedule = EmployeeScheduleModel::find($employeeScheduleId);

        $this->deletePayslipItems($employeeSchedule);

        $employeeSchedule->delete();
    }

    public function confirmDeleteEmployeeSchedule($employeeScheduleId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeSchedule', ['employeeScheduleId' => $employeeScheduleId]);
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

    public function render()
    {
        $employeeSchedules = $this->getEmployeeSchedules();
        
        return view('livewire.employee.employee-schedule', compact('employeeSchedules'));
    }
}
