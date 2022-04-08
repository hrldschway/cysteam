<?php

namespace App\Http\Livewire\EmployeeAllowance;

use App\Models\Employee;
use App\Models\EmployeeAllowance;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search;

    public $isModal = false;

    public $employeeAllowanceId;

    public $selectedEmployee;

    public $employees;

    public $employee_id, $name, $amount;

    protected function rules()
    {       
        return [
            'employee_id' => ['bail', 'required'],
            'name' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric', 'min:0'],
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
    ];

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'name',
            'amount',
            'employeeAllowanceId',
            'employees'
        ]);
    }

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployees();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($employeeAllowanceId)
    {
        $employeeAllowance = EmployeeAllowance::find($employeeAllowanceId);
        $this->employeeAllowanceId = $employeeAllowanceId;

        $this->employee_id = $employeeAllowance->employee_id;
        $this->name = $employeeAllowance->name;
        $this->amount = $employeeAllowance->amount;

        $employee = Employee::find($employeeAllowance->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeAllowance::updateOrCreate(['id' => $this->employeeAllowanceId], [
            'employee_id' => $validated['employee_id'],
            'name' => $validated['name'],
            'amount' => $validated['amount'],
        ]);

        session()->flash('message', $this->employeeAllowanceId ? 'Employee Allowance was updated.' : 'Employee Allowance was created.');

        $this->closeCreateModal();
    }

    public function confirmDelete($employeeAllowanceId)
    {
        session()->flash('message', 'Employee Allowance was deleted!');

        EmployeeAllowance::find($employeeAllowanceId)->delete();
    }

    public function confirmDeleteEmployeeAllowance($employeeAllowanceId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeAllowance', ['employeeAllowanceId' => $employeeAllowanceId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $employeeAllowances = EmployeeAllowance::searchEmployeeAllowances($this->search)->latest()->paginate();

        return view('livewire.employee-allowance.index', compact('employeeAllowances'));
    }
}
