<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use App\Models\Item;
use App\Services\InventoryService;
use App\Traits\InventoryTrait;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, InventoryTrait;

    public $item;
    public $inventory;
    public $itemName;
    public $warehouseName;

    protected function rules()
    {
        return [
            'item.id' => ['bail', 'required', 'exists:items,id'],
            'inventory.purchase_price' => ['bail', 'required', 'numeric', 'gt:0'],
            'inventory.quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'inventory.warehouse_id' => ['bail', 'nullable', 'exists:warehouses,id'],
            'inventory.purchase_date' => ['bail', 'required', 'date'],
            'inventory.lot_number' => ['bail', 'nullable'],
            'inventory.expiration_at' => ['bail', 'nullable', 'date']
        ];
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->inventory ? 'The inventory was successfully updated.' :
            'The inventory was successfully created.';

        $this->inventory->item_id = $this->item->id;
        $this->inventory->purchase_date = isset($this->inventory->purchase_date) ? Carbon::parse($this->inventory->purchase_date)->format('Y-m-d') : null;  
        $this->inventory->expiration_at = isset($this->inventory->expiration_at) ?  Carbon::parse($this->inventory->expiration_at)->format('Y-m-d') : null;
        $this->inventory->save();

        $this->closeModal();
        $this->emitTo('inventories.item-inventories', 'refresh');
        $this->emitTo('inventories.index', 'refresh');
        $this->alert('success', 'Inventory Created', [
            'position' => 'center',
            'timer' => 2000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($inventoryId = null, $itemId = null)
    {
        $this->inventory = Inventory::findOrNew($inventoryId);
        $this->item = Item::findOrNew($itemId);

        if ($this->inventory->id) {
            $this->inventory->purchase_date = Carbon::parse($this->inventory->purchase_date)->format('F j, Y');
            $this->inventory->expiration_at = Carbon::parse($this->inventory->expiration_at)->format('F j, Y');
        }

        if ($this->inventory->warehouse_id) {
            $this->warehouseName = $this->inventory->warehouse->name;
        }

        if ($this->item->id) {
            $this->itemName = $this->item->name;
        }
    }

    public function render()
    {
        return view('livewire.inventories.form');
    }
}
