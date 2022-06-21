<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $inventoryWithdrawalId;
    public $description, $employee_id, $employeeName;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'employee_id' => ['required'],
            'description' => ['nullable']
        ];
    }

    protected $validationAttributes = [
        'employee_id' => 'employee',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'description',
            'inventoryWithdrawalId',
            'employeeName',
            'isButtonEnabled',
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
        $this->isModal = false;

        if ($this->employee_id) {
            $this->dispatchBrowserEvent('reset-selected-employee');
        }
    }

    public function openEditModal($inventoryWithdrawalId)
    {
        $this->reset('isButtonEnabled');
        
        $inventoryWithdrawal = InventoryWithdrawal::find($inventoryWithdrawalId);
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;

        $this->employee_id = $inventoryWithdrawal->employee_id;
        $this->description = $inventoryWithdrawal->description;

        $employee = $inventoryWithdrawal->employee;
        $this->employeeName = $employee->full_name;
        $this->getEmployees();
        
        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        InventoryWithdrawal::updateOrCreate(['id' => $this->inventoryWithdrawalId], [
            'employee_id' => $validated['employee_id'],
            'description' => $validated['description'],
        ]);

        session()->flash('message', $this->inventoryWithdrawalId ? 'Inventory Withdrawal was updated.' : 'Inventory Withdrawal was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function confirmDeleteInventoryWithdrawal($inventoryWithdrawalId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteInventoryWithdrawal', ['inventoryWithdrawalId' => $inventoryWithdrawalId]);
    }

    public function confirmDelete($inventoryWithdrawalId)
    {
        session()->flash('message', 'Inventory Withdrawal was deleted!');

        InventoryWithdrawal::find($inventoryWithdrawalId)->delete();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $inventoryWithdrawals = InventoryWithdrawal::when($this->search, function ($query) {
            $query->whereHas('employee', function ($query) {
                $query->searchEmployees($this->search);
            });
        })->latest()->paginate();

        return view('livewire.inventory-withdrawals.index', compact('inventoryWithdrawals'));
    }
}
