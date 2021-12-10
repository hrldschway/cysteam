<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory as ModelsReceiptEntryInventory;
use App\Models\Warehouse;
use App\Traits\HistoryTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntryInventory extends ModalComponent
{
    use WithPagination;
    use HistoryTrait;

    public $receiptEntryId;

    public ModelsReceiptEntryInventory $receiptEntryInventory;

    protected function rules()
    {
        $receiptEntry = $this->getReceiptEntry();
        $receiptEntryInventoryQuantity = $receiptEntry->purchaseOrderItem
            ->receiptEntryInventories()->where('is_free', false)->sum('quantity');

        return [
            'receiptEntryInventory.quantity' => ['nullable', 'numeric', 'min:0.1', 'lte:' . abs($receiptEntry->received_quantity - $receiptEntryInventoryQuantity)],
            'receiptEntryInventory.free_quantity' => ['nullable', 'numeric', 'gt:0'],
            'receiptEntryInventory.warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'receiptEntryInventory.purchase_date' => ['required'],
            'receiptEntryInventory.lot_number' => ['nullable'],
            'receiptEntryInventory.lot_expiration_date' => ['nullable'],
        ];
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function getReceiptEntry()
    {
        return ReceiptEntry::find($this->receiptEntryId);
    }

    public function getReceiptEntryInventory()
    {
        $receiptEntry = $this->getReceiptEntry();
        $this->receiptEntryInventory->receipt_entry_id = $receiptEntry->id;
        $this->receiptEntryInventory->item_id = $receiptEntry->item_id;
        $this->receiptEntryInventory->purchase_order_item_id = $receiptEntry->purchase_order_item_id;
        $this->receiptEntryInventory->purchase_price = $receiptEntry->cost_per_unit;
        $this->receiptEntryInventory->user_id = auth()->user()->id;
    }

    public function updateReceiptEntryInventory()
    {
        dump($this->receiptEntryInventory);
    }

    public function updatedReceiptEntryInventoryPurchaseDate($value)
    {
        $this->receiptEntryInventory->purchase_date = Carbon::createFromFormat('y/m/d', $value)->format('Y-m-d');
    }
    
    public function updatedReceiptEntryInventoryLotExpirationDate($value)
    {
        $this->receiptEntryInventory->lot_expiration_date = Carbon::createFromFormat('y/m/d', $value)->format('Y-m-d');
    }

    public function saveReceiptEntryInventory()
    {
        $this->validate();
        $this->getReceiptEntryInventory();

        // DB::transaction(function () {
            if($this->receiptEntryInventory->quantity) {
                unset($this->receiptEntryInventory->free_quantity);
                $this->receiptEntryInventory->save();
                $this->receiptEntryInventory->user()->associate(auth()->user()->id)->save();
                // $this->generateHistory($this->receiptEntryInventory);
            }

            // if($this->receiptEntryInventory->free_quantity) {
            //     $purchasePrice = ($this->receiptEntryInventory->quantity * $this->receiptEntryInventory->purchase_price)
            //         / ($this->receiptEntryInventory->quantity + $this->receiptEntryInventory->free_quantity);
            //     if (!$this->receiptEntryInventory->quantity) {
            //         $purchasePrice = $this->receiptEntryInventory->purchase_price / $this->receiptEntryInventory->free_quantity;
            //     }
            //     $this->receiptEntryInventory->quantity = $this->receiptEntryInventory->free_quantity;
            //     $this->receiptEntryInventory->purchase_price = $purchasePrice;
            //     $this->receiptEntryInventory->is_free = true;
            //     unset($this->receiptEntryInventory->free_quantity);
            //     $this->receiptEntryInventory->user()->associate(auth()->user())->save();
            //     $this->generateHistory($this->receiptEntryInventory);
            // }
        // });

        $refresh;
    }

    public function mount($receiptEntryId)
    {
        $this->receiptEntryId = $receiptEntryId;
        $this->receiptEntryInventory = new ModelsReceiptEntryInventory();
    }

    public function render()
    {
        $receiptEntry = $this->getReceiptEntry();

        $item = $receiptEntry->item;

        $warehouses = Warehouse::select('id', 'name')->orderBy('name')->get();

        $receiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->where('is_free', false)->latest()->paginate(4, ['*'], 'receipt_entry_inventory_page');

        $freeReceiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->where('is_free', true)->latest()->paginate(4, ['*'], 'free_receipt_entry_inventory_page');

        return view('livewire.receipt-entries.receipt-entry-inventory', compact(
            'receiptEntry',
            'item',
            'warehouses',
            'receiptEntryInventories',
            'freeReceiptEntryInventories'
        ));
    }
}
