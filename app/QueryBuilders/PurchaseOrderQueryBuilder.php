<?php

namespace App\QueryBuilders;

use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\ReceiptEntryInventory;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;

class PurchaseOrderQueryBuilder extends Builder
{
    public function getReceiptEntryInventoriesForBatch(PurchaseOrder $purchaseOrder, ?string $batchNumber)
    {
        $purchaseOrderItemIds = $purchaseOrder->purchaseOrderItems()
            ->select('id')->pluck('id');
        $receiptEntryInventories = ReceiptEntryInventory::select(
            'id',
            'item_id',
            'quantity',
            'purchase_price',
            'batch',
            'has_inventory',
            'mrr_number',
            'bank',
            'check_number'
        )->selectRaw('(purchase_price * quantity) as total_amount')
            ->with('item:id,name')
            ->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
            ->where('batch', $batchNumber);
        if ($batchNumber) {
            $receiptEntryInventories = $receiptEntryInventories->where('has_inventory', true);
        }
        return $receiptEntryInventories;
    }

    public function getPayableTransaction(PurchaseOrder $purchaseOrder, float $receiptEntryInventoryTotalAmount)
    {
        if ($payable = Payable::where('partner_type', Supplier::class)
            ->where('partner_id', $purchaseOrder->supplier_id)->first()
        ) {
            return $payable->payableTransactions()->select(
                'id',
                'payable_id',
                'source_type',
                'source_id',
                'amount',
                'balance',
                'type',
                'invoice_number',
                'invoice_at',
                'due_date_at'
            )->where('source_type', PurchaseOrder::class)
                ->where('source_id', $purchaseOrder->id)
                ->where('amount', $receiptEntryInventoryTotalAmount);
        }
        return new PayableTransaction();
    }
}
