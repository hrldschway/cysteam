<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use App\Traits\InventoryTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert, InventoryTrait;

    public $itemId, $purchasePrice, $quantity, $warehouseId, 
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

    public function create()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $inventory = new Inventory();
            $inventory->item_id = $this->itemId;
            $inventory->purchase_price = $this->purchasePrice;
            $inventory->quantity = $this->quantity;
            $inventory->warehouse_id = $this->warehouseId;
            $inventory->purchase_date = Carbon::parse($this->purchaseDate)->format('Y-m-d');
            $inventory->lot_number = $this->lotNumber;
            $inventory->expiration_at = isset($this->expirationAt) ? 
                Carbon::parse($this->expirationAt)->format('Y-m-d') : null;
            $inventory->user_id = auth()->user()->id;
            $inventory->save();

            $this->storeInventory($inventory);

            DB::commit();

            $this->closeModal();
            $this->emitTo('inventories.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory was successfully created.',
            ]);
        } catch(\Throwable $th) {
            DB::rollBack();
            throw($th);
        }
    }

    public function render()
    {
        return view('livewire.inventories.form');
    }
}
