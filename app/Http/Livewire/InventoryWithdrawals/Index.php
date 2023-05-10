<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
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

    public $isModal = false;

    public $inventoryWithdrawalId;
    public $isButtonEnabled = true;
    public $description, $employee_id, 
        $supplier_id, $employeeName, $supplierName, 
        $customer_id, $customerName, $date;

    protected function rules()
    {
        return [
            'employee_id' => ['required'],
            'supplier_id' => ['nullable'],
            'customer_id' => ['nullable'],
            'description' => ['nullable'],
            'date' => ['required']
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
            'supplier_id',
            'customer_id',
            'description',
            'inventoryWithdrawalId',
            'employeeName',
            'supplierName',
            'customerName',
            'isButtonEnabled',
            'date'
        ]);


        $this->customer_id = null;
        $this->customerName = null;
    }

    public function renderSelects()
    {
        $this->dispatchBrowserEvent('load-selects');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->renderSelects();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        if ($this->employee_id) {
            $this->dispatchBrowserEvent('reset-selected-values');
        }

        if ($this->supplier_id) {
            $this->dispatchBrowserEvent('reset-selected-values');
        }

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-values');
        }

        $this->resetForm();
    }

    public function openEditModal($inventoryWithdrawalId)
    {
        $this->reset('isButtonEnabled');
        
        $inventoryWithdrawal = InventoryWithdrawal::find($inventoryWithdrawalId);
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;

        $this->employee_id = $inventoryWithdrawal->employee_id;
        $this->supplier_id = $inventoryWithdrawal->supplier_id;
        $this->customer_id = $inventoryWithdrawal->customer_id;
        $this->description = $inventoryWithdrawal->description;
        $this->date = $inventoryWithdrawal->date;

        if ($inventoryWithdrawal->supplier) {
            $this->supplierName = $inventoryWithdrawal->supplier->name;
        }

        if ($inventoryWithdrawal->customer) {
            $this->customerName = $inventoryWithdrawal->customer->name;
        }

        $employee = $inventoryWithdrawal->employee;
        $this->employeeName = $employee->full_name;
        $this->renderSelects();
        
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
            'supplier_id' => $validated['supplier_id'],
            'customer_id' => $validated['customer_id'],
            'description' => $validated['description'],
            'date' => $validated['date']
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
            })->orWhereHas('supplier', function ($query) {
                $query->searchSuppliers($this->search);
            })->orWhereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->latest()->paginate();

        return view('livewire.inventory-withdrawals.index', compact('inventoryWithdrawals'));
    }
}
