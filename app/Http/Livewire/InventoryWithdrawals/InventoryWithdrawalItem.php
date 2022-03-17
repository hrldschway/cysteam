<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem as ModelsInventoryWithdrawalItem;
use App\Models\Item;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryWithdrawalItem extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $inventoryWithdrawalId;

    public $search; 

    public $isModal = false;

    public $inventoryWithdrawalItemId;

    public $selectedItem;

    public $items;

    public $quantity, $item_id, $inventory_withdrawal_id;

    protected function rules()
    {
        return [
            'item_id' => ['bail', 
                    'required', 
                    'exists:items,id',
                    function ($attribute, $value, $fail) {
                        $exists = ModelsInventoryWithdrawalItem::where('item_id', $this->item_id)
                            ->where('inventory_withdrawal_id', $this->inventoryWithdrawalId)
                            ->where('id', '!=', $this->inventoryWithdrawalItemId)
                            ->exists();
                        if ($exists) $fail('The item is already selected.');
                    }
                ],
            'quantity' => ['numeric', 'required', 'gt:0']
        ];
    }

    protected $validationAttributes = [
        'item_id' => 'item',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'item_id',
            'quantity',
            'inventoryWithdrawalItemId',
            'selectedItem',
            'items'
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-items');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->item_id) {
            $this->dispatchBrowserEvent('reset-selected-item');
        }

        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($inventoryWithdrawalItemId)
    {
        $inventoryWithdrawalItem = ModelsInventoryWithdrawalItem::find($inventoryWithdrawalItemId);
        $this->inventoryWithdrawalItemId = $inventoryWithdrawalItemId;

        $this->item_id = $inventoryWithdrawalItem->item_id;
        $this->inventory_withdrawal_id = $inventoryWithdrawalItem->inventory_withdrawal_id;
        $this->quantity = $inventoryWithdrawalItem->quantity;

        $item = Item::find($inventoryWithdrawalItem->item->id);
        $this->selectedItem = $item->name_with_brand;

        $this->isModal = true;
    }

    public function store()
    {
        
        $validated = $this->validate();

        ModelsInventoryWithdrawalItem::updateOrCreate(['id' => $this->inventoryWithdrawalItemId], [
            'inventory_withdrawal_id' => $this->inventoryWithdrawalId,
            'item_id' => $this->item_id,
            'quantity' => $this->quantity,
        ]);
        
        session()->flash('message', $this->inventoryWithdrawalItemId ? 'Inventory Withdrawal Item was updated.' : 'Inventory Withdrawal Item was created.');

        $this->closeCreateModal();
    }

    public function confirmDeleteInventoryWithdrawalItem($inventoryWithdrawalItemId)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteInventoryWithdrawalItem', ['inventoryWithdrawalItemId' => $inventoryWithdrawalItemId]);
    }

    public function confirmDelete($inventoryWithdrawalItemId)
    {
        session()->flash('message', 'Inventory Withdrawal Item was deleted!');

        ModelsInventoryWithdrawalItem::find($inventoryWithdrawalItemId)->delete();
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

    public function mount($inventoryWithdrawalId)
    {
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;
    }

    public function render()
    {
        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems()
            ->when($this->search, function ($query) {
                $query->whereHas('item', function ($query) {
                    $query->searchItems($this->search);
                });
            })->paginate();

        return view('livewire.inventory-withdrawals.inventory-withdrawal-item', compact('inventoryWithdrawal', 'inventoryWithdrawalItems'));
    }
}
