<?php

namespace App\Http\Livewire\InventoryWithdrawalGroups\InventoryWithdrawals;

use App\Models\InventoryWithdrawalGroup;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class AttachForm extends ModalComponent
{
    use LivewireAlert;

    public $inventoryWithdrawalGroup;
    public $inventoryWithdrawalId;

    protected function rules()
    {
        return [
            'inventoryWithdrawalId' => ['bail', 'required', 'exists:inventory_withdrawals,id']
        ];
    }

    public function mount($inventoryWithdrawalGroupId)
    {
        $this->inventoryWithdrawalGroup = InventoryWithdrawalGroup::find($inventoryWithdrawalGroupId);
    }

    public function attach()
    {
        $this->validate();

        $this->inventoryWithdrawalGroup->inventoryWithdrawals()->attach($this->inventoryWithdrawalId);

        $this->inventoryWithdrawalGroup->total_amount = $this->inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_amount');
        $this->inventoryWithdrawalGroup->total_sales = $this->inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_sales');
        $this->inventoryWithdrawalGroup->save();

        $this->closeModal();
        $this->emitTo('inventory-withdrawal-groups.inventory-withdrawals.index', 'refresh');
        $this->emitTo('inventory-withdrawal-groups.details', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The inventory withdrawal was successfully attached.',
        ]);
    }

    public function render()
    {
        return view('livewire.inventory-withdrawal-groups.inventory-withdrawals.attach-form');
    }
}
