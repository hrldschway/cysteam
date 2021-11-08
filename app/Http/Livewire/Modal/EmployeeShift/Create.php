<?php

namespace App\Http\Livewire\Modal\EmployeeShift;

use App\Http\Livewire\EmployeeShift\Index;
use App\Models\EmployeeShift;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent
{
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

    public function create()
    {
        $validated = $this->validate();

        $employeeShift = new EmployeeShift($validated);

        $employeeShift->save();
        
        $this->closeModalWithEvents([
            Index::getName() => 'employeeShiftCreated'
        ]);
    }

    public function render()
    {
        return view('livewire.modal.employee-shift.create');
    }
}
