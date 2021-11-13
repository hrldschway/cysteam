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
    }

    public function create()
    {
        $validated = $this->validate();

        $employeeShift = new EmployeeShift($validated);

        $employeeShift->save();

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

    public function updateSearch()
    {
        $this->resetPage();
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
