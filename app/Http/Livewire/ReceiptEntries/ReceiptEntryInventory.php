<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemHistoryType;
use App\Enums\PurchaseOrderItemState;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Helpers\AttributeAccessorHelper;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\PurchaseOrderItem;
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
    public $receivedAt;
    public $lot_number;
    public $expiration_at;
    public $isLate;
    public $sellingPrice, $sellingPriceWithTax;

    protected function rules()
    {
        $receiptEntry = $this->getReceiptEntry();
        $receiptEntryInventoryQuantity = $receiptEntry->purchaseOrderItem
            ->receiptEntryInventories()->where('is_free', false)->sum('quantity');

        $remainingQuantity = $this->isLate ? $receiptEntry->remaining_quantity_without_batch_and_inventory : $receiptEntry->remaining_quantity;

        return [
            'quantity' => ['nullable', 'numeric', 'min:0.1', 'lte:' . $remainingQuantity],
            'free_quantity' => ['nullable', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'purchase_date' => ['required', 'date_format:y/m/d'],
            'receivedAt' => ['required', 'date_format:y/m/d'],
            'lot_number' => ['nullable'],
            'expiration_at' => ['nullable'],
            'sellingPrice' => ['required', 'numeric', 'gt:0']
        ];
    }

    protected function recalculateUnitPurchasePrice()
    {
        $receiptEntry = $this->getReceiptEntry();
        $unitPrice = AttributeAccessorHelper::divnum($receiptEntry->total_cost, $receiptEntry->receiptEntryInventories->sum('quantity'));
        foreach ($receiptEntry->receiptEntryInventories as $receiptEntryInventory) {
            $receiptEntryInventory->purchase_price = $unitPrice;
            $receiptEntryInventory->save();
        }
    }

    public static function modalMaxWidth(): string
    {
        return '7xl';
    }

    public function updatedSellingPrice($value)
    {
        $this->sellingPriceWithTax = round(applyTax(floatval($value)), 2);
    }

    public function getReceiptEntry()
    {
        return ReceiptEntry::find($this->receiptEntryId);
    }

    public function getReceiptEntryInventory()
    {
        $purchase_date = $this->purchase_date
            ? Carbon::createFromFormat('y/m/d', $this->purchase_date)->format('Y-m-d') : null;
        $expiration_at = $this->expiration_at
            ? Carbon::createFromFormat('y/m/d', $this->expiration_at)->format('Y-m-d') : null;
        $receivedAt = $this->receivedAt
            ? Carbon::createFromFormat('y/m/d', $this->receivedAt)->format('Y-m-d') : null;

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
        $receiptEntryInventory->received_at = $receivedAt;
        $receiptEntryInventory->lot_number = $this->lot_number;
        $receiptEntryInventory->expiration_at = $expiration_at;
        return $receiptEntryInventory;
    }

    public function saveReceiptEntryInventory()
    {
        $this->validate();

        DB::transaction(function () {


            $receiptEntryInventory = $this->getReceiptEntryInventory();
            $freeQuantity = $receiptEntryInventory->free_quantity;

            if ($receiptEntryInventory->quantity) {
                $receiptEntryInventory = $this->getReceiptEntryInventory();
                unset($receiptEntryInventory->free_quantity);
                $receiptEntryInventory->save();
                $receiptEntryInventory->user()->associate(auth()->user()->id)->save();
            }

            if ($freeQuantity) {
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

            $this->reset([
                'quantity', 'free_quantity', 'warehouse_id',
                'lot_number', 'expiration_at',
            ]);
            $this->purchase_date = Carbon::today()->format('y/m/d');
            $this->receivedAt = Carbon::today()->format('y/m/d');
            $this->dispatchBrowserEvent('reset-warehouse-select');
        });

        $refresh;
        $this->emitTo('purchase-orders.receipt-entry', 'refreshReceiptEntries');
    }

    public function removeReceiptEntryInventory(ModelsReceiptEntryInventory $receiptEntryInventory)
    {
        $receiptEntryInventory->history()->delete();
        $receiptEntryInventory->delete();
    }

    public function saveReceiptEntryInventories()
    {
        $receiptEntry = $this->getReceiptEntry();

        if (!$receiptEntry->is_received_quantity_equals_not_free_inventory_quantity && !$this->isLate) {
            session()->flash('error', 'The total quantity of draft receipt entry inventory is not equal to receipt entry received quantity.');
        }

        try {
            DB::beginTransaction();
            foreach ($receiptEntryInventories = $receiptEntry
                ->receiptEntryInventories()
                ->whereNull('batch')
                ->where('has_inventory', false)
                ->get() as $receiptEntryInventory) {
                $inventory = new Inventory($receiptEntryInventory->getOriginal());
                $inventory->source_type = PurchaseOrderItem::class;
                $inventory->source_id = $receiptEntryInventory->purchase_order_item_id;
                $inventory->original_quantity = $receiptEntryInventory->quantity;
                $inventory->save();

                if ($this->isLate) {
                    $receiptEntry->received_quantity += $inventory->original_quantity;
                    $receiptEntry->save();

                    $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                    $purchaseOrderItem->quantity = $receiptEntry->received_quantity;
                    $purchaseOrderItem->save();
                }

                event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, 0, $inventory->purchase_price, auth()->user()->id));
                $this->generateHistory($inventory);

                if ($receiptEntry->received_quantity > 0) {
                    $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::DEBIT, $receiptEntry->received_quantity);
                }

                $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                $purchaseOrderItem->save();

                $receiptEntryInventory->has_inventory = true;
                $receiptEntryInventory->save();

                if ($receiptEntry->item()->exists() && floatval($this->sellingPrice)) {
                    $item = $receiptEntry->item;
                    $item->price = $this->sellingPrice;
                    $item->save();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        } catch (\Throwable $th) {
            DB::rollBack();
        }

        session()->flash('status', 'The receipt entry inventories was inserted to inventory!');
        $this->closeModal();
        $this->emit('refreshReceiptEntry', $receiptEntry->id);
        return redirect()->route('receiptEntries.receiptEntry', $receiptEntry->purchaseOrderItem->purchase_order_id);
    }

    public function mount($receiptEntryId, $isLate = false)
    {
        $this->receiptEntryId = $receiptEntryId;
        $this->receiptEntryInventory = new ModelsReceiptEntryInventory();
        $this->purchase_date = Carbon::today()->format('y/m/d');
        $this->receivedAt = Carbon::today()->format('y/m/d');
        $this->isLate = $isLate;
        $this->sellingPrice = Item::select('price')->where(
            'id',
            ReceiptEntry::select('item_id')
                ->where('id', $this->receiptEntryId)
                ->pluck('item_id')
                ->first()
        )
            ->pluck('price')
            ->first();
        $this->sellingPriceWithTax = round(applyTax($this->sellingPrice), 2);
    }

    public function render()
    {
        $receiptEntry = $this->getReceiptEntry();

        $item = $receiptEntry->item;

        $receiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->whereNull('batch')->where('has_inventory', false)->where('is_free', false)->latest()
            ->paginate(4, ['*'], 'receipt_entry_inventory_page');

        $freeReceiptEntryInventories = $receiptEntry->purchaseOrderItem->receiptEntryInventories()
            ->whereNull('batch')->where('has_inventory', false)->where('is_free', true)->latest()
            ->paginate(4, ['*'], 'free_receipt_entry_inventory_page');

        return view('livewire.receipt-entries.receipt-entry-inventory', compact(
            'receiptEntry',
            'item',
            'receiptEntryInventories',
            'freeReceiptEntryInventories'
        ));
    }
}
