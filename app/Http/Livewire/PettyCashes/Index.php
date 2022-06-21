<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\Employee;
use App\Models\PettyCash;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public $sortBy = 'all';

    public $isModal = false;

    public $pettyCashId;

    public $selectedEmployee;

    public $employees;

    public $employee_id, $amount, $purpose;

    protected function rules()
    {       
        return [
            'employee_id' => ['bail', 
                'required',
                'exists:employees,id',
                function ($attribute, $value, $fail) {
                    $exists = PettyCash::where('employee_id', $this->employee_id)
                        ->where('id', '!=', $this->pettyCashId)
                        ->exists();
                    if ($exists) $fail('The employee is already have petty cash.');
                }
            ],
            'amount' => ['bail', 'required', 'numeric', 'gt:0'],
            'purpose' => ['bail', 'required']
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'amount',
            'purpose',
            'pettyCashId',
            'employees',
        ]);
    }

    public function getEmployees()
    {
        $this->dispatchBrowserEvent('load-employees');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getEmployees();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->employee_id) {
            $this->dispatchBrowserEvent('reset-selected-employee');
        }

        $this->resetForm();

        $this->isModal = false;
    }

    public function openEditModal($pettyCashId)
    {
        $this->resetForm();
        $pettyCash = PettyCash::find($pettyCashId);
        $this->pettyCashId = $pettyCashId;

        $this->employee_id = $pettyCash->employee_id;
        $this->amount = $pettyCash->amount;
        $this->purpose = $pettyCash->purpose;

        $employee = Employee::find($pettyCash->employee->id);
        $this->selectedEmployee = $employee->full_name;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        PettyCash::updateOrCreate(['id' => $this->pettyCashId], [
            'employee_id' => $validated['employee_id'],
            'amount' => $validated['amount'],
            'purpose' => $validated['purpose'],
        ]);

        session()->flash('message', $this->pettyCashId ? 'Petty Cash was updated.' : 'Petty Cash was created.');

        $this->closeCreateModal();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmDeletePettyCash($pettyCashId)
    {
        session()->flash('message', 'Petty Cash was deleted!');

        PettyCash::find($pettyCashId)->delete();
    }

    public function confirm($pettyCashId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pettyCashId' => $pettyCashId]);
    }

    public function render()
    {
        $pettyCashes = PettyCash::searchPettyCashes($this->search)
                        ->when($this->sortBy == 'desc' || $this->sortBy == 'asc', function($query) {
                            $query->orderBy('created_at', $this->sortBy);
                        })->orderByDesc('created_at')
                        ->paginate();

        return view('livewire.petty-cashes.index', compact('pettyCashes'));
    }
}
