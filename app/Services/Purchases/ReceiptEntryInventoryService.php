<?php

namespace App\Services\Purchases;

use App\Enums\GeneralInventoryType;
use App\Enums\ItemHistoryType;
use App\Enums\PurchaseOrderItemState;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use App\Models\ReceiptEntryInventory;
use App\Traits\GeneralInventorable;
use App\Traits\HistoryTrait;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ReceiptEntryInventoryService
{
    use GeneralInventorable, HistoryTrait, PayableTransactionTrait;

    public function saveReceiptEntryInventoryToInventories(ReceiptEntry $receiptEntry, float $sellingPrice, bool $isLate = false)
    {
        try {
            DB::beginTransaction();
            foreach ($receiptEntryInventories = $receiptEntry->receiptEntryInventories()
                ->whereNull('batch')->where('has_inventory', false)
                ->get() as $receiptEntryInventory) {
                $this->generateGeneralInventory($receiptEntryInventory, GeneralInventoryType::DEBIT(), $receiptEntryInventory->quantity);

                $inventory = new Inventory($receiptEntryInventory->getOriginal());
                $inventory->source_type = PurchaseOrderItem::class;
                $inventory->source_id = $receiptEntryInventory->purchase_order_item_id;
                $inventory->original_quantity = $receiptEntryInventory->quantity;
                $inventory->save();

                if ($isLate) {
                    $receiptEntry->received_quantity += $inventory->original_quantity;
                    $receiptEntry->save();

                    $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                    $purchaseOrderItem->quantity = $receiptEntry->received_quantity;
                    $purchaseOrderItem->save();
                }

                event(new ItemHistoryWasGenerated(ItemHistoryType::COST(), $inventory->id, 0, $inventory->purchase_price, auth()->user()->id));
                $this->generateHistory($inventory);

                $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
                $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                $purchaseOrderItem->save();

                $receiptEntryInventory->has_inventory = true;
                $receiptEntryInventory->save();

                if ($receiptEntry->item()->exists() && floatval($sellingPrice)) {
                    $item = $receiptEntry->item;
                    $item->price = $sellingPrice;
                    $item->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }

    public function generateReceiptEntryInventory(PurchaseOrder $purchaseOrder, ReceiptEntry $receiptEntry, array $attributes)
    {
        try {
            DB::beginTransaction();
            if ($freeQuantity = Arr::get($attributes, 'free_quantity')) {
                $purchasePrice = bcdiv(
                    bcmul(Arr::get($attributes, 'quantity'), $receiptEntry->cost_per_unit, 2),
                    bcadd(Arr::get($attributes, 'quantity'), $freeQuantity, 2),
                    2
                );

                if (Arr::get($attributes, 'quantity')) {
                    $purchasePrice = bcdiv($receiptEntry->cost_per_unit, $freeQuantity, 2);
                }

                $receiptEntryInventory = new ReceiptEntryInventory([
                    'item_id' => $receiptEntry->item_id,
                    'user_id' => object_get(auth()->user(), 'id'),
                    'receipt_entry_id' => $receiptEntry->id,
                    'purchase_order_item_id' => $receiptEntry->purchase_order_item_id,
                    'bank' => Arr::get($attributes, 'bank'),
                    'check_number' => Arr::get($attributes, 'check_number'),
                    'purchase_price' => $purchasePrice,
                    'quantity' => Arr::get($attributes, 'quantity'),
                    'trade_type' => Arr::get($attributes, 'trade_type'),
                    'warehouse_id' => Arr::get($attributes, 'warehouse_id'),
                    'purchase_date' => Arr::get($attributes, 'purchase_date'),
                    'expiration_at' => Arr::get($attributes, 'expiration_at'),
                    'lot_number' => Arr::get($attributes, 'lot_number'),
                    'lot_expiration_date' => Arr::get($attributes, 'lot_expiration_date'),
                    'is_free' => true
                ]);
                $receiptEntryInventory->save();
            }

            if ($quantity = Arr::get($attributes, 'quantity')) {
                $receiptEntryInventory = new ReceiptEntryInventory([
                    'item_id' => $receiptEntry->item_id,
                    'user_id' => object_get(auth()->user(), 'id'),
                    'receipt_entry_id' => $receiptEntry->id,
                    'purchase_order_item_id' => $receiptEntry->purchase_order_item_id,
                    'bank' => Arr::get($attributes, 'bank'),
                    'check_number' => Arr::get($attributes, 'check_number'),
                    'purchase_price' => $receiptEntry->cost_per_unit,
                    'quantity' => Arr::get($attributes, 'quantity'),
                    'trade_type' => Arr::get($attributes, 'trade_type'),
                    'warehouse_id' => Arr::get($attributes, 'warehouse_id'),
                    'purchase_date' => Arr::get($attributes, 'purchase_date'),
                    'expiration_at' => Arr::get($attributes, 'expiration_at'),
                    'lot_number' => Arr::get($attributes, 'lot_number'),
                    'lot_expiration_date' => Arr::get($attributes, 'lot_expiration_date'),
                ]);
                $receiptEntryInventory->save();
            }

            $this->saveReceiptEntryInventoryToInventories(
                $receiptEntry,
                Item::select('price')->where('id', $receiptEntry->item_id)->pluck('price')->first()
            );

            $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
            $receiptEntry->received_quantity = ReceiptEntryInventory::selectRaw('SUM(quantity) AS received_quantity')
                ->where('receipt_entry_id', $receiptEntry->id)
                ->where('is_free', false)
                ->pluck('received_quantity')
                ->first();
            $receiptEntry->total_cost = bcmul($purchaseOrderItem->discounted_price, $receiptEntry->received_quantity);
            $receiptEntry->balance = bcsub($purchaseOrderItem->quantity, $receiptEntry->received_quantity, 2);
            $receiptEntry->is_saved = true;
            $receiptEntry->save();

            $purchaseOrder->total_amount = ReceiptEntry::selectRaw('SUM(total_cost) as received_amount')
                ->whereIn(
                    'purchase_order_item_id',
                    PurchaseOrderItem::select('id')
                        ->where('purchase_order_id', $purchaseOrder->id)
                        ->pluck('id')
                )->pluck('received_amount')
                ->first();

            if ($hasSavedAllReceiptEntries = ReceiptEntry::whereIn(
                'purchase_order_item_id',
                PurchaseOrderItem::select('id')
                    ->where('purchase_order_id', $purchaseOrder->id)
                    ->pluck('id')
            )
                ->where('is_saved', false)
                ->doesntExist()
            ) {
                $purchaseOrder->is_finalized = true;
                if ($purchaseOrder->supplier) {
                    $this->createPayableTransaction(
                        $purchaseOrder,
                        $purchaseOrder->supplier->payable->id,
                        $receiptEntry->total_cost,
                        'add',
                        $purchaseOrder->due_date_at,
                        null,
                        null,
                        Arr::get($attributes, 'invoiceAt'),
                        Arr::get($attributes, 'invoiceNo')
                    );

                    $insertBatch = object_get($purchaseOrder, 'receipt_entry_inventories_latest_batch', 0) + 1;
                    DB::table('receipt_entry_inventories')->whereIn('id', $purchaseOrder->receipt_entry_inventory_ids_without_payable_transaction)
                        ->update(['batch' => $insertBatch]);

                    if ($purchaseOrder->receipt_entry_inventories_latest_batch > 1) {
                        $purchaseOrder->payable_amount += $receiptEntry->total_cost;
                        $purchaseOrder->save();
                    }
                }
            }
            $purchaseOrder->save();

            DB::commit();
            return $receiptEntry;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
