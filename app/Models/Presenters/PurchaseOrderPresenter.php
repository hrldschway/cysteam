<?php

namespace App\Models\Presenters;

use App\Enums\PurchaseOrderState;
use App\Models\ReceiptEntryInventory;
use Illuminate\Support\Facades\DB;

trait PurchaseOrderPresenter
{
  public function getIsCompletedAttribute(): bool
  {
    return $this->state == PurchaseOrderState::COMPLETED;
  }

  public function getHasDisbursementAttribute()
  {
    if (
      $this->payableTransaction()->exists()
      && $this->payableTransaction->disbursements()->exists()
    ) {
      return true;
    }
    return false;
  }

  public function getTotalOrderedAmountAttribute()
  {
    $totalOrderedAmount = 0;

    foreach ($this->purchaseOrderItems as $purchaseOrderItem) {
      foreach ($purchaseOrderItem->sizes as $size) {
        $totalOrderedAmount += ($purchaseOrderItem->discounted_unit_price * $size->total_quantity);
      }

      if ($purchaseOrderItem->piece_quantity) {
        $totalOrderedAmount += $purchaseOrderItem->discounted_unit_price * $purchaseOrderItem->piece_quantity;
      }
    }

    return $totalOrderedAmount;
  }

  public function getTotalGrossSalesAttribute()
  {
    $totalGrossSales = 0;

    foreach ($this->purchaseOrderItems as $purchaseOrderItem) {
      foreach ($purchaseOrderItem->sizes as $size) {
        $totalGrossSales += ($purchaseOrderItem->selling_price * $size->total_quantity);
      }

      if ($purchaseOrderItem->piece_quantity) {
        $totalGrossSales += $purchaseOrderItem->selling_price * $purchaseOrderItem->piece_quantity;
      }
    }

    return $totalGrossSales;
  }

  public function getUpdatedTotalGrossSalesAttribute()
  {
    $updatedTotalGrossSales = 0;

    foreach ($this->purchaseOrderItems as $purchaseOrderItem) {
      foreach ($purchaseOrderItem->sizes as $size) {
        $updatedTotalGrossSales += ($purchaseOrderItem->item->price_with_tax * $size->total_quantity);
      }

      if ($purchaseOrderItem->piece_quantity) {
        if ($purchaseOrderItem->item) {
          $updatedTotalGrossSales += $purchaseOrderItem->item->price_with_tax * $purchaseOrderItem->piece_quantity;
        }
      }
    }

    return $updatedTotalGrossSales;
  }

  public function getTotalCostAttribute(): float
  {
    return $this->purchaseOrderItems()->selectRaw('sum(quantity * discounted_price)
            as total_cost')->pluck('total_cost')->first() ?? 0;
  }

  public function getReceiptEntryInventoriesLatestBatchAttribute(): int
  {
    $purchaseOrderItemIds = $this->purchaseOrderItems()->select('id')->pluck('id');
    return object_get(ReceiptEntryInventory::select('batch')->distinct()
      ->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
      ->orderByDesc('batch')->first(), 'batch', 0);
  }

  public function getReceiptEntryInventoryIdsWithoutPayableTransactionAttribute()
  {
    $purchaseOrderItemIds = $this->purchaseOrderItems()->select('id')->pluck('id');
    return ReceiptEntryInventory::select('id')->whereIn('purchase_order_item_id', $purchaseOrderItemIds)
      ->whereNull('batch')->pluck('id');
  }

  public function getNoPayableTransactionTotalAmountAttribute()
  {
    $purchaseOrderItemIds = $this->purchaseOrderItems()->select('id')->pluck('id');
    return ReceiptEntryInventory::selectRaw('SUM(purchase_price * quantity) as total_amount')
      ->whereIn('purchase_order_item_id', $purchaseOrderItemIds)->whereNull('batch')
      ->pluck('total_amount')->first() ?? 0;
  }

  public function getNonFreePayableTransactionReceiptInventoryTotalAttribute()
  {
    return ReceiptEntryInventory::whereIn(
      'purchase_order_item_id',
      $this->purchaseOrderItems()->pluck('id')
    )
      ->whereNull('batch')
      ->where('is_free', false)
      ->sum(DB::raw('purchase_price * quantity'));
  }

  public function getHasReceiptEntryInventoryWithoutPayableAttribute()
  {
    $purchaseOrderItemIds = $this->purchaseOrderItems()->select('id')->pluck('id');
    return ReceiptEntryInventory::whereIn('purchase_order_item_id', $purchaseOrderItemIds)
      ->whereNull('batch')->exists();
  }
}
