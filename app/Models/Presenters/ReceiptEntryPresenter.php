<?php

namespace App\Models\Presenters;

use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;

trait ReceiptEntryPresenter
{
    public function getRemainingQuantityAttribute(): float
    {
        return abs($this->received_quantity - $this->purchaseOrderItem->receipt_entry_inventory_total_quantity);
    }

    public function getRemainingQuantityWithoutBatchAndInventoryAttribute(): float
    {
        return $this->balance - $this->purchaseOrderItem->receipt_entry_inventory_quantity_without_batch_and_inventory;
    }

    public function getIsReceivedQuantityEqualsNotFreeInventoryQuantityAttribute(): bool
    {
        return $this->received_quantity == $this->purchaseOrderItem
            ->receiptEntryInventories()->selectRaw('sum(quantity) as total_quantity')
            ->where('is_free', false)->pluck('total_quantity')->first();
    }

    public function getHasReceiptEntryInventoryWithoutBatchAttribute()
    {
        return $this->purchaseOrderItem->has_receipt_entry_inventory_without_batch;
    }

    public function getHasInitialPayableTransactionAttribute(): bool
    {
        return PayableTransaction::where('payable_id', $this->purchaseOrderItem
            ->purchaseOrder->supplier->payable->id ?? null)->where('source_type', PurchaseOrder::class)
            ->where('source_id', $this->purchaseOrderItem->purchase_order_id)->exists();
    }

    public function getHasInventoryAttribute(): bool
    {
        return $this->purchaseOrderItem->receiptEntryInventories()->exists();
    }
}
