<?php

namespace App\Models\Presenters;

trait ReceiptEntryPresenter
{
    public function getRemainingQuantityAttribute(): float
    {
        return abs($this->received_quantity - $this->purchaseOrderItem->receipt_entry_inventory_total_quantity);
    }

    public function getRemainingQuantityWithoutBatchAttribute(): float
    {
        return $this->balance - $this->purchaseOrderItem->receipt_entry_inventory_quantity_without_batch;
    }

    public function getIsReceivedQuantityEqualsNotFreeInventoryQuantityAttribute(): bool
    {
        return $this->received_quantity == $this->purchaseOrderItem
            ->receiptEntryInventories()->selectRaw('sum(quantity) as total_quantity')
            ->where('is_free', false)->pluck('total_quantity')->first();
    }

    public function getHasInventoryAttribute(): bool
    {
        return $this->purchaseOrderItem->receiptEntryInventories()->exists();
    }
}
