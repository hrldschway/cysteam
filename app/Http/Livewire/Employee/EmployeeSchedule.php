<?php

namespace App\Http\Livewire\Employee;

use App\Models\EmployeeSchedule as ModelsEmployeeSchedule;
use App\Models\EmployeeShift;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeSchedule extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $isModal = false;
    public $employeeScheduleId;

    public $employee_id;
    public $employee_shift_id;
    public $start_at;
    public $end_at;

    protected function rules()
    {
        return [
            'employee_id' => ['bail', 'required'],
            'employee_shift_id' => ['bail', 'required'],
            'start_at' => ['bail', 'required'],
            'end_at' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->employee_id = '';
        $this->employee_shift_id = '';
        $this->start_at = '';
        $this->end_at = '';
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeSchedule::updateOrCreate(['id' => $this->employeeScheduleId], [
            'employee_id' => $this->employee_id,
            'employee_shift_id' => $this->employee_shift_id,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
        ]);

        session()->flash('message', $this->employeeScheduleId ? 'Employee Schedule was updated.' : 'Employee Schedule was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($employeeScheduleId)
    {
        $employeeSchedule = EmployeeSchedule::find($employeeScheduleId);
        $this->employeeScheduleId = $employeeScheduleId;

        $this->employee_id = $employeeSchedule->employee_id;
        $this->employee_shift_id = $employeeSchedule->employee_shift_id;
        $this->start_at = $employeeSchedule->start_at;
        $this->end_at = $employeeSchedule->end_at;

        $this->isModal = true;
    }

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employeeSchedules = ModelsEmployeeSchedule::searchEmployeeSchedules($this->search)->latest()->paginate();

        return view('livewire.employee.employee-schedule', compact('employeeSchedules'));
    }

    public function getListeners()
    {
        return [
            'employeeScheduleCreated' =>'$refresh',
        ];
    }
}
