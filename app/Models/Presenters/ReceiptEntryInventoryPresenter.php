<?php

namespace App\Models\Presenters;

use App\Models\Payable;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Str;

trait ReceiptEntryInventoryPresenter
{
    public function getPurchaseOrderAttribute(): PurchaseOrder
    {
        return $this->purchaseOrderItem->purchaseOrder;
    }

    public function getPurchaseRequestAttribute(): PurchaseRequest
    {
        return $this->purchase_order->purchaseRequest;
    }

    public function getSupplierAttribute(): ?Supplier
    {
        return $this->purchase_order->supplier;
    }

    public function getPayableTransactionAttribute()
    {
        if ($payable = Payable::where('partner_type', Supplier::class)
            ->where('partner_id', object_get($this->supplier, 'id'))->first()
        ) {
            return $payable->payableTransactions()->select(
                'id',
                'payable_id',
                'source_type',
                'source_id',
                'amount',
                'balance',
                'type',
                'invoice_number'
            )->selectRaw("DATE_FORMAT(`due_date_at`, '%M %d, %Y') as due_date")
                ->selectRaw("DATE_FORMAT(`invoice_at`, '%M %d, %Y') as invoice_date")
                ->where('source_type', PurchaseOrder::class)->where('source_id', object_get($this->purchase_order, 'id'))
                ->where('amount', $this->receipt_entry_batch_amount)->first();
        }
    }

    public function getReceiptEntryBatchAmountAttribute(): float
    {
        $purchaseOrderItemIds = $this->purchase_order->purchaseOrderItems()->pluck('id');
        return ReceiptEntryInventory::selectRaw('SUM((purchase_price * quantity)) as total_amount')
            ->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
            ->where('batch', $this->batch)->pluck('total_amount')->first();
    }

    public function getPurchaseRequestIdAttribute(): string
    {
        return Str::padLeft(object_get($this->purchase_request, 'id', 0), 6, 0);
    }

    public function getPurchaseOrderIdAttribute(): string
    {
        return Str::padLeft(object_get($this->purchase_order, 'id', 0), 6, 0);
    }

    public function getReceivedDateAttribute(): ?string
    {
        if ($inventoryCount = $this->purchaseOrderItem->inventories()
            ->selectRaw('COUNT(*) AS inventory_count')
            ->pluck('inventory_count')->first() === 1
        ) {
            $inventory = $this->purchaseOrderItem->inventories()
                ->select('received_at')->first();
            if ($inventory->received_at) {
                return Carbon::parse($inventory->received_at)->format('F j, Y');
            }
        }

        $inventory = $this->purchaseOrderItem->inventories()
            ->where('original_quantity', $this->quantity)->first();

        if ($inventory && $inventory->received_at) {
            return Carbon::parse($inventory->received_at)->format('F j, Y');
        }
        return null;
    }
}
