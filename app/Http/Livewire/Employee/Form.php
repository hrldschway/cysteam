<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $employee;

    public function mount($employeeId = null)
    {
        $this->employee = Employee::findOrNew($employeeId);

        if ($this->employee->id) {
            $this->employee->birthday = isset($this->employee->birthday) ? 
                Carbon::parse($this->employee->birthday)->format('F j, Y') : null;
        }
    }

    protected function rules()
    {
        return [
            'employee.first_name' => ['bail', 'required'],
            'employee.middle_name' => ['bail', 'nullable'],
            'employee.last_name' => ['bail', 'required'],
            'employee.gender' => ['bail', 'nullable'],
            'employee.birthday' => ['bail', 'nullable', 'date'],
            'employee.contact_number' => ['bail', 'nullable', 'numeric'],
            'employee.address' => ['bail', 'nullable'],
        ];
    }

    public static function modalMaxWidth(): string
    {
        return '5xl';
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->employee->id ?
            'The employee was successfully updated.' :
                'The employee was successfully created.';

        $this->employee->birthday = isset($this->employee->birthday) ? 
            Carbon::parse($this->employee->birthday)->format('Y-m-d') : null;
        $this->employee->save();

        $this->closeModal();
        $this->emitTo('employee.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.employee.form');
    }
}
