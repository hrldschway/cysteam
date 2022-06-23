<?php

namespace App\Http\Livewire\EmployeeShift;

use App\Models\EmployeeShift;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    
    public $isModal = false;
    public $employeeShiftId;

    public $title;
    public $time_start;
    public $time_end;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'time_start' => ['bail', 'required'],
            'time_end' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->title = '';
        $this->time_start = '';
        $this->time_end = '';
        $this->employeeShiftId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeShift::updateOrCreate(['id' => $this->employeeShiftId], [
            'title' => $this->title,
            'time_start' => $this->time_start,
            'time_end' => $this->time_end,
        ]);

        session()->flash('message', $this->employeeShiftId ? 'Employee Shift was updated.' : 'Employee Shift was created.');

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

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    } 

    public function openEditModal($employeeShiftId)
    {
        $employeeShift = EmployeeShift::find($employeeShiftId);
        $this->employeeShiftId = $employeeShiftId;

        $this->title = $employeeShift->title;
        $this->time_start = $employeeShift->time_start;
        $this->time_end = $employeeShift->time_end;

        $this->isModal = true;
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($employeeShiftId)
    {
        session()->flash('message', 'Employee Shift was deleted!');

        EmployeeShift::find($employeeShiftId)->delete();
    }

    public function confirm($employeeShiftId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['employeeShiftId' => $employeeShiftId]);
    }

    public function render()
    {
        $employeeShifts = EmployeeShift::searchEmployeeShifts($this->search)->latest()->paginate();

        return view('livewire.employee-shift.index', compact('employeeShifts'));
    }

    public function getListeners()
    {
        return [
            'employeeShiftCreated' =>'$refresh',
        ];
    }
}
