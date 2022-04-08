<?php

namespace App\Http\Livewire\Employee;

use App\Models\Employee;
use App\Models\EmployeeAllowance;
use Livewire\Component;
use Livewire\WithPagination;

class Allowance extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $employeeId;
    public $isCreateAllowanceModal = false;
    public $isEditAllowanceModal = false;

    public EmployeeAllowance $employeeAllowance;

    protected $rules = [
        'employeeAllowance.name' => ['required'],
        'employeeAllowance.amount' => ['required', 'numeric', 'gt:0'],
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateAllowanceModal()
    {
        $this->employeeAllowance = new EmployeeAllowance();
        
        $this->isCreateAllowanceModal = true;
    }

    public function openEditAllowanceModal(EmployeeAllowance $employeeAllowance)
    {
        $this->employeeAllowance = $employeeAllowance;
        
        $this->isEditAllowanceModal = true;
    }

    public function closeModal()
    {
        $this->isCreateAllowanceModal = false;
        $this->isEditAllowanceModal = false;
    }

    public function store()
    {
        $this->validate();
        
        $employeeAllowance = $this->employeeAllowance;
        $employeeAllowance->employee_id = $this->employeeId;
        $employeeAllowance->save();

        $this->closeModal();
    }

    public function confirmDeleteAllowance($employeeAllowanceId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteAllowance', ['employeeAllowanceId' => $employeeAllowanceId]);
    }

    public function confirmDelete(EmployeeAllowance $employeeAllowance)
    {
        $employeeAllowance->delete();
    }

    public function mount($employeeId)
    {
        $this->employeeId = $employeeId;
    }

    public function render()
    {
        $employee = Employee::find($this->employeeId);
        $employeeAllowances = $employee->employeeAllowances()
            ->where('name', 'LIKE', '%' . $this->search . '%')
            ->paginate(15, ['*'], 'allowances');

        return view('livewire.employee.allowance', compact('employee', 'employeeAllowances'));
    }
}
