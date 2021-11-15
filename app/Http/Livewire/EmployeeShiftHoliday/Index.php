<?php

namespace App\Http\Livewire\EmployeeShiftHoliday;

use App\Models\EmployeeShiftHoliday;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    
    public $isModal = false;
    public $employeeShiftHolidayId;

    public $title;
    public $rate;

    protected function rules()
    {
        return [
            'title' => ['bail', 'required'],
            'rate' => ['bail', 'required', 'numeric'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->title = '';
        $this->rate = '';
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeShiftHoliday::updateOrCreate(['id' => $this->employeeShiftHolidayId], [
            'title' => $this->title,
            'rate' => $this->rate,
        ]);

        session()->flash('message', $this->employeeShiftHolidayId ? 'Employee Shift Holiday was updated.' : 'Employee Shift Holiday was created.');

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

    public function openEditModal($employeeShiftHolidayId)
    {
        $employeeShiftHoliday = EmployeeShiftHoliday::find($employeeShiftHolidayId);
        $this->employeeShiftHolidayId = $employeeShiftHolidayId;

        $this->title = $employeeShiftHoliday->title;
        $this->rate = $employeeShiftHoliday->rate;

        $this->isModal = true;
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employeeShiftHolidays = EmployeeShiftHoliday::searchEmployeeShiftHolidays($this->search)->latest()->paginate();

        return view('livewire.employee-shift-holiday.index', compact('employeeShiftHolidays'));
    }

    public function getListeners()
    {
        return [
            'employeeShiftHolidayCreated' =>'$refresh',
        ];
    }
}
