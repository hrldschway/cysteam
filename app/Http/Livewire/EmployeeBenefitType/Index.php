<?php

namespace App\Http\Livewire\EmployeeBenefitType;

use App\Models\EmployeeBenefitType;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $employeeBenefitTypeId;

    public $name, $description;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'description' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->description = '';
    }

    public function store()
    {
        $validated = $this->validate();

        EmployeeBenefitType::updateOrCreate(['id' => $this->employeeBenefitTypeId], [
            'name' => $this->name,
            'description' => $this->description,
        ]);

        session()->flash('message', $this->employeeBenefitTypeId ? 'Employee Benefit Type was updated.' : 'Employee Benefit Type was created.');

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

    public function openEditModal($employeeBenefitTypeId)
    {
        $employeeBenefitType = EmployeeBenefitType::find($employeeBenefitTypeId);
        $this->employeeBenefitTypeId = $employeeBenefitTypeId;

        $this->name = $employeeBenefitType->name;
        $this->description = $employeeBenefitType->description;

        $this->isModal = true;
    }

    public function confirmDelete($employeeBenefitTypeId)
    {
        session()->flash('message', 'Employee Benefit Type was deleted!');

        EmployeeBenefitType::find($employeeBenefitTypeId)->delete();
    }

    public function confirm($employeeBenefitTypeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['employeeBenefitTypeId' => $employeeBenefitTypeId]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employeeBenefitTypes = EmployeeBenefitType::searchEmployeeBenefitTypes($this->search)->latest()->paginate();

        return view('livewire.employee-benefit-type.index', compact('employeeBenefitTypes'));
    }

    public function getListeners()
    {
        return [
            'employeeBenefitTypeCreated' =>'$refresh',
        ];
    }
}
