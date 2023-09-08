<?php

namespace App\Http\Livewire\Inventories;

use App\Enums\GeneralInventoryType;
use App\Models\Inventory;
use App\Models\Warehouse;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class SplitInventoryForm extends Component
{
    use GeneralInventorable;

    public $inventoryId;

    public $cost, $quantity, $warehouse_id, $lot_number, $expiration_at, $purchase_date;

    public $warehouseText, $remainingQuantity;

    protected function rules()
    {
        $sourceInventory = $this->getInventory();
        return [
            'cost' => ['bail', 'required', 'numeric', 'gt:0'],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0', function ($attr, $value, $fail) use ($sourceInventory) {
                if ($sourceInventory && $sourceInventory->quantity && ($sourceInventory->quantity <= $value)) {
                    $fail('The split inventory quantity must not be equal or greater than the source inventory quantity.');
                }
            }],
            'warehouse_id' => ['bail', 'nullable', 'exists:warehouses,id'],
            'lot_number' => ['bail', 'nullable'],
            'expiration_at' => ['bail', 'nullable', 'date'],
            'purchase_date' => ['bail', 'nullable', 'date']
        ];
    }

    protected function getWarehouseText()
    {
        $this->warehouseText = Warehouse::select('name')->where('id', $this->warehouse_id)
            ->pluck('name')->first();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedQuantity($value)
    {
    }

    public function updatedPurchaseDate($value)
    {
    }

    protected function getInventory()
    {
        return Inventory::find($this->inventoryId);
    }

    public function saveSplitInventory()
    {
        $this->validate();
        $sourceInventory = $this->getInventory();
        $inventory = new Inventory([
            'item_id' => object_get($sourceInventory, 'item_id', null),
            'user_id' => object_get(auth()->user(), 'id', null),
            'purchase_price' => $this->cost,
            'quantity' => $this->quantity,
            'source_type' => Inventory::class,
            'source_id' => object_get($sourceInventory, 'id', null),
            'purchase_date' => $this->purchase_date ? Carbon::parse($this->purchase_date)->format('Y-m-d') : null,
            'expiration_at' => $this->expiration_at ? Carbon::parse($this->expiration_at)->format('Y-m-d') : null
        ]);

        DB::transaction(function () use ($sourceInventory, $inventory) {
            $sourceInventory->quantity -= $inventory->quantity;
            $sourceInventory->save();
            $inventory->save();
            $this->generateGeneralInventory($sourceInventory, GeneralInventoryType::CREDIT(), $inventory->quantity);
            $this->generateGeneralInventory($inventory, GeneralInventoryType::DEBIT(), $inventory->quantity);
        });

        session()->flash('status', 'The split inventory was created.');

        return redirect()->route('inventories.show', $sourceInventory->id);
    }

    public function mount($inventoryId)
    {
        $this->inventoryId = $inventoryId;
        $inventory = $this->getInventory();
        $this->cost = object_get($inventory, 'purchase_price', 0);
        $this->warehouse_id = object_get($inventory, 'warehouse_id', null);
        $this->lot_number = object_get($inventory, 'lot_number', null);
        $this->purchase_date = object_get($inventory, 'purchase_date', false)
            ? Carbon::parse($inventory->purchase_date)->format('m/d/Y') : null;
        $this->expiration_at = object_get($inventory, 'expiration_at', false)
            ? Carbon::parse($inventory->expiration_at)->format('m/d/Y') : null;
        $this->remainingQuantity = object_get($inventory, 'quantity', 0);
        $this->getWarehouseText();
    }

    public function render()
    {
        $inventory = $this->getInventory();
        return view('livewire.inventories.split-inventory-form', compact('inventory'));
    }
}
