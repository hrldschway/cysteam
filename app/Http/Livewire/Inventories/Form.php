<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Item;
use App\Services\InventoryService;
use App\Traits\InventoryTrait;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, InventoryTrait;

    public $itemId, $itemLabel, $purchasePrice, $quantity, $warehouseId,
        $purchaseDate, $lotNumber, $expirationAt;

    protected function rules()
    {
        return [
            'itemId' => ['bail', 'required', 'exists:items,id'],
            'purchasePrice' => ['bail', 'required', 'numeric'],
            'quantity' => ['bail', 'required', 'numeric'],
            'warehouseId' => ['bail', 'nullable', 'exists:warehouses,id'],
            'purchaseDate' => ['required', 'date'],
            'lotNumber' => ['bail', 'nullable'],
            'expirationAt' => ['bail', 'nullable', 'date']
        ];
    }

    public function create(InventoryService $inventoryService)
    {
        $this->validate();
        $inventoryService->saveInventory([
            'item_id' => $this->itemId,
            'purchase_price' => $this->purchasePrice,
            'quantity' => $this->quantity,
            'warehouse_id' => $this->warehouseId,
            'purchase_date' => $this->purchaseDate
                ? Carbon::parse($this->purchaseDate)->format('Y-m-d') : null,
            'lot_number' => $this->lotNumber,
            'expiration_at' => $this->expirationAt,
            'user_id' => object_get(auth()->user(), 'id')
        ]);
        $this->emitTo('inventories.item-inventories', 'refresh');
        $this->emitTo('inventories.index', 'refresh');
        $this->alert('success', 'Inventory was created.', [
            'position' => 'center',
            'timer' => 2000,
            'toast' => false,
            'text' => '',
        ]);
        $this->closeModal();
    }

    public function mount(?int $itemId = null)
    {
        $this->itemId = $itemId;
        $this->itemLabel = Item::select('name')
            ->where('id', $this->itemId)
            ->pluck('name')->first();
    }

    public function render()
    {
        return view('livewire.inventories.form');
    }
}
