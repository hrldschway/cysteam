<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $inventoryWithdrawal;
    public $employeeName;
    public $supplierName;
    public $customerName;

    protected function rules()
    {
        return [
            'inventoryWithdrawal.employee_id' => ['bail', 'required', 'exists:employees,id'],
            'inventoryWithdrawal.supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'inventoryWithdrawal.customer_id' => ['bail', 'nullable', 'exists:customers,id'],
            'inventoryWithdrawal.description' => ['bail', 'nullable'],
            'inventoryWithdrawal.date' => ['bail', 'required', 'date'],
        ];
    }

    public function mount($inventoryWithdrawalId = null)
    {
        $this->inventoryWithdrawal = InventoryWithdrawal::findOrNew($inventoryWithdrawalId);
        
        if ($this->inventoryWithdrawal->id) {
            $this->employeeName = $this->inventoryWithdrawal->employee->full_name;
            $this->inventoryWithdrawal->date = Carbon::parse($this->inventoryWithdrawal->date)->format('F j, Y');

            if ($this->inventoryWithdrawal->supplier) {
                $this->supplierName = $this->inventoryWithdrawal->supplier->name;
            }

            if ($this->inventoryWithdrawal->customer) {
                $this->customerName = $this->inventoryWithdrawal->customer->name;
            }
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->inventoryWithdrawal->id
            ? 'The inventory withdrawal was successfully updated.'
            : 'The inventory withdrawal was successfully created.';

        $this->inventoryWithdrawal->date = Carbon::parse($this->inventoryWithdrawal->date)->format('Y-m-d');
        $this->inventoryWithdrawal->save();

        $this->closeModal();
        $this->emitTo('inventory-withdrawals.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.inventory-withdrawals.form');
    }
}
