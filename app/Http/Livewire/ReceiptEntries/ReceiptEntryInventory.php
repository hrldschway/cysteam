<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Enums\GeneralInventoryType;
use App\Enums\PurchaseOrderItemState;
use App\Helpers\AttributeAccessorHelper;
use App\Models\Inventory;
use App\Models\Lot;
use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory as ModelsReceiptEntryInventory;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntryInventory extends ModalComponent
{
    use WithPagination;
    use HistoryTrait;
    use GeneralInventorable;

    protected $paginationTheme = 'bootstrap';

    public $receiptEntryId;
    public $quantity;
    public $free_quantity;
    public $warehouse_id;
    public $purchase_date;
    public $lot_number;
    public $lot_expiration_date;

    protected function rules()
    {
        $receiptEntry = $this->getReceiptEntry();
        $receiptEntryInventoryQuantity = $receiptEntry->purchaseOrderItem
            ->receiptEntryInventories()->where('is_free', false)->sum('quantity');

        return [
            'quantity' => ['nullable', 'numeric', 'min:0.1', 'lte:' . abs($receiptEntry->received_quantity - $receiptEntryInventoryQuantity)],
            'free_quantity' => ['nullable', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'purchase_date' => ['required'],
            'lot_number' => ['nullable'],
            'lot_expiration_date' => ['nullable'],
        ];
    }

    protected function recalculateUnitPurchasePrice()
    {
        $receiptEntry = $this->getReceiptEntry();
        $unitPrice = AttributeAccessorHelper::divnum($receiptEntry->total_cost, $receiptEntry->receiptEntryInventories->sum('quantity'));
        foreach($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
            $receiptEntryInventory->purchase_price = $unitPrice;
            $receiptEntryInventory->save();
        }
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
        $purchase_date = $this->purchase_date
            ? Carbon::createFromFormat('y/m/d', $this->purchase_date)->format('Y-m-d') : null;
        $lot_expiration_date = $this->lot_expiration_date 
            ? Carbon::createFromFormat('y/m/d', $this->lot_expiration_date)->format('Y-m-d') : null;

        $receiptEntry = $this->getReceiptEntry();
        $receiptEntryInventory = new ModelsReceiptEntryInventory();
        $receiptEntryInventory->receipt_entry_id = $receiptEntry->id;
        $receiptEntryInventory->item_id = $receiptEntry->item_id;
        $receiptEntryInventory->purchase_order_item_id = $receiptEntry->purchase_order_item_id;
        $receiptEntryInventory->purchase_price = $receiptEntry->cost_per_unit;
        $receiptEntryInventory->user_id = auth()->user()->id;
        $receiptEntryInventory->quantity = $this->quantity;
        $receiptEntryInventory->free_quantity = $this->free_quantity;
        $receiptEntryInventory->warehouse_id = $this->warehouse_id;
        $receiptEntryInventory->purchase_date = $purchase_date;
        $receiptEntryInventory->lot_number = $this->lot_number;
        $receiptEntryInventory->lot_expiration_date = $lot_expiration_date;
        return $receiptEntryInventory;
    }

    public function saveReceiptEntryInventory()
    {
        $this->validate();

        DB::transaction(function () {
            $receiptEntryInventory = $this->getReceiptEntryInventory();
            $freeQuantity = $receiptEntryInventory->free_quantity;
            
            if($receiptEntryInventory->quantity) {
                $receiptEntryInventory = $this->getReceiptEntryInventory();
                unset($receiptEntryInventory->free_quantity);
                $receiptEntryInventory->save();
                $receiptEntryInventory->user()->associate(auth()->user()->id)->save();
            }

            if($freeQuantity) {
                $receiptEntryInventory = $this->getReceiptEntryInventory();
                $purchasePrice = ($receiptEntryInventory->quantity * $receiptEntryInventory->purchase_price)
                    / ($receiptEntryInventory->quantity + $freeQuantity);

                if (!$receiptEntryInventory->quantity) {
                    $purchasePrice = $receiptEntryInventory->purchase_price / $freeQuantity;
                }
                $receiptEntryInventory->quantity = $freeQuantity;
                $receiptEntryInventory->purchase_price = $purchasePrice;
                $receiptEntryInventory->is_free = true;
                unset($receiptEntryInventory->free_quantity);
                $receiptEntryInventory->save();
                $receiptEntryInventory->user()->associate(auth()->user())->save();
            }

            $this->recalculateUnitPurchasePrice();

            $this->reset([
                'quantity', 'free_quantity','warehouse_id',
                'purchase_date', 'lot_number','lot_expiration_date',
            ]);
            $this->dispatchBrowserEvent('reset-warehouse-select');
        });

        $refresh;
    }

    public function removeReceiptEntryInventory(ModelsReceiptEntryInventory $receiptEntryInventory)
    {
        $receiptEntryInventory->history()->delete();
        $receiptEntryInventory->delete();
    }

    public function saveReceiptEntryInventories()
    {
        $receiptEntry = $this->getReceiptEntry();

        if ($receiptEntry->received_quantity != $receiptEntry->receiptEntryInventories()->where('is_free', false)->sum('quantity')) {
            session()->flash('error', 'No receipt entry was inserted to inventory!');
        }

        try {
            DB::beginTransaction();
            foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
                $inventory = new Inventory($receiptEntryInventory->getOriginal());
                $inventory->source_type = get_class($receiptEntryInventory->purchaseOrderItem);
                $inventory->source_id = $receiptEntryInventory->purchaseOrderItem->id;
                $inventory->save();
        
                if ($receiptEntryInventory->lot_number && $receiptEntryInventory->lot_expiration_date) {
                    $lot = new Lot();
                    $lot->lot_number = $receiptEntryInventory->lot_number;
                    $lot->expiration_date = $receiptEntryInventory->lot_expiration_date;
                    $lot->save();
        
                    $lot->inventories()->attach($inventory);
                }
        
                $this->generateHistory($inventory);
            }
        
            if ($receiptEntry->received_quantity == $receiptEntry->receiptEntryInventories()->where('is_free', false)->sum('quantity')) {
                if ($receiptEntry->received_quantity > 0) {
                    $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::DEBIT, $receiptEntry->received_quantity);
                }
        
                $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                $purchaseOrderItem->save();

                DB::commit();
                session()->flash('status', 'The receipt entry inventories was inserted to inventory!');
                $this->closeModal();
                $this->emit('refreshReceiptEntry', $receiptEntry->id);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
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

        $receiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->where('is_free', false)->latest()->paginate(4, ['*'], 'receipt_entry_inventory_page');

        $freeReceiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->where('is_free', true)->latest()->paginate(4, ['*'], 'free_receipt_entry_inventory_page');

        return view('livewire.receipt-entries.receipt-entry-inventory', compact(
            'receiptEntry',
            'item',
            'receiptEntryInventories',
            'freeReceiptEntryInventories'
        ));
    }
}
