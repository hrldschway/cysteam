<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Models\EmployeeSchedule as EmployeeScheduleModel;
use App\Models\EmployeeShift;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeSchedule extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $isModal = false;
    public $employeeScheduleId;
    public $selectedShift;

    public $employee_id, $employee_shift_id, $start_at, $end_at;

    public $search;

    protected function rules()
    {
        return [
            'employee_id' => ['bail', 'required'],
            'employee_shift_id' => ['bail', 'required'],
            'start_at' => ['bail', 'required'],
            'end_at' => ['bail', 'required'],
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
        // $this->employee_shift_id = null;
        // $this->start_at = '';
        // $this->end_at = '';

        // $this->selectedShift = '';

        // $this->employeeScheduleId = null;

        $this->reset(['employee_shift_id', 'start_at', 'end_at', 'selectedShift', 'employeeScheduleId']);
    }
    
    public function updateSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetPage();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();

        $refresh;
        $this->render();
    }

    // public function getEmployeeSchedules()
    // {
    //     $employee = Employee::find($this->employee_id);
    //     $this->employee_id = $employee->id;

    //     return $employee->employeeSchedules()->searchEmployeeSchedules($this->search)->latest()->paginate();
    // }

    public function openEditModal($employeeScheduleId)
    {
        $employeeSchedule = EmployeeScheduleModel::find($employeeScheduleId);
        $this->employeeScheduleId = $employeeScheduleId;

        $this->employee_id = $employeeSchedule->employee_id;
        $this->employee_shift_id = $employeeSchedule->employee_shift_id;
        $this->start_at = Carbon::parse($employeeSchedule->start_at)->format('Y-m-d\TH:i');
        $this->end_at = Carbon::parse($employeeSchedule->end_at)->format('Y-m-d\TH:i');

        $employeeShift = EmployeeShift::find($employeeSchedule->employeeShift->id);
        $this->selectedShift = $employeeShift->title;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeScheduleModel::updateOrCreate(['id' => $this->employeeScheduleId], [
            'employee_id' => $validated['employee_id'],
            'employee_shift_id' => $validated['employee_shift_id'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        session()->flash('message', $this->employeeScheduleId ? 'Employee Schedule was updated.' : 'Employee Schedule was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($employeeScheduleId)
    {
        session()->flash('message', 'Employee Schedule was deleted!');

        EmployeeScheduleModel::find($employeeScheduleId)->delete();
    }

    public function confirm($employeeScheduleId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['employeeScheduleId' => $employeeScheduleId]);
    }

    public function mount($employeeId)
    {
        $this->employee_id = $employeeId;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $employee = Employee::find($this->employee_id);
        $this->employee_id = $employee->id;

        $employeeSchedules = $employee->employeeSchedules()->searchEmployeeSchedules($this->search)->latest()->paginate();

        // $employeeSchedules = $this->getEmployeeSchedules();

        return view('livewire.employee.employee-schedule', compact('employeeSchedules'));
    }
}
