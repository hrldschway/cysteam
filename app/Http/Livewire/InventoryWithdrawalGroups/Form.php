<?php

namespace App\Http\Livewire\InventoryWithdrawalGroups;

use App\Models\InventoryWithdrawalGroup;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $inventoryWithdrawalGroup;

    protected function rules()
    {
        return [
            'inventoryWithdrawalGroup.name' => ['bail', 'required']
        ];
    }

    public function mount($inventoryWithdrawalGroupId = null)
    {
        $this->inventoryWithdrawalGroup = InventoryWithdrawalGroup::findOrNew($inventoryWithdrawalGroupId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->inventoryWithdrawalGroup->id
            ? 'The inventory withdrawal group was successfully updated.'
            : 'The inventory withdrawal group was successfully created.';
            
        $this->inventoryWithdrawalGroup->save();

        $this->closeModal();
        $this->emitTo('inventory-withdrawal-groups.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }
    
    public function render()
    {
        return view('livewire.inventory-withdrawal-groups.form');
    }
}
