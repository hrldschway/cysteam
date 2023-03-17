<?php

namespace App\Http\Livewire\InventoryWithdrawalGroup;

use App\Models\InventoryWithdrawalGroup;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $inventoryWithdrawalGroupId;
    public $name;
    public $isButtonEnabled = true;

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

    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'inventoryWithdrawalGroupId',
            'isButtonEnabled'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }
    
    public function openEditModal($inventoryWithdrawalGroupId)
    {
        $this->reset('isButtonEnabled');

        $inventoryWithdrawalGroup = InventoryWithdrawalGroup::find($inventoryWithdrawalGroupId);
        $this->inventoryWithdrawalGroupId = $inventoryWithdrawalGroupId;

        $this->name = $inventoryWithdrawalGroup->name;

        $this->isModal = true;
    }

    public function confirm($inventoryWithdrawalGroupId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['inventoryWithdrawalGroupId' => $inventoryWithdrawalGroupId]);
    }

    public function confirmDelete($inventoryWithdrawalGroupId)
    {
        session()->flash('message', 'Inventory Withdrawal Group was deleted!');

        InventoryWithdrawalGroup::find($inventoryWithdrawalGroupId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        InventoryWithdrawalGroup::updateOrCreate(['id' => $this->inventoryWithdrawalGroupId], [
            'name' => $validated['name'],
        ]);

        session()->flash('message', $this->inventoryWithdrawalGroupId ? 'Inventory Withdrawal Group was updated.' : 'Inventory Withdrawal Group was created.');
        
        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $inventoryWithdrawalGroups = InventoryWithdrawalGroup::searchInventoryWithdrawalGroups($this->search)->latest()->paginate(15);

        return view('livewire.inventory-withdrawal-group.index', compact('inventoryWithdrawalGroups'));
    }
}
