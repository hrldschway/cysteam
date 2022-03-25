<?php

namespace App\Http\Livewire\Department;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $departmentId;

    public $name;

    protected function rules()
    {
        return [
            'name' => ['bail', 'required'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->departmentId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Department::updateOrCreate(['id' => $this->departmentId], [
            'name' => $this->name,
        ]);

        session()->flash('message', $this->departmentId ? 'Department was updated.' : 'Department was created.');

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

    public function openEditModal($departmentId)
    {
        $department = Department::find($departmentId);
        $this->departmentId = $departmentId;

        $this->name = $department->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($departmentId)
    {
        session()->flash('message', 'Department was deleted!');

        Department::find($departmentId)->delete();
    }

    public function confirm($departmentId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['departmentId' => $departmentId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $departments = Department::searchDepartments($this->search)->latest()->paginate();

        return view('livewire.department.index', compact('departments'));
    }
}
