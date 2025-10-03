<?php

namespace App\Services\Purchases;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequest;
use App\Models\Supplier;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
  public function generatePurchaseOrder(array $attributes)
  {
    try {
      $purchaseRequest = new PurchaseRequest([
        'name' => Arr::get($attributes, 'name'),
        'state' => PurchaseRequestState::APPROVED,
        'description' => Arr::get($attributes, 'description'),
        'user_id' => object_get(auth()->user(), 'id'),
        'supplier_id' => Arr::get($attributes, 'supplier_id'),
        'volume' => Arr::get($attributes, 'volume'),
        'weight' => Arr::get($attributes, 'weight'),
      ]);
      $purchaseRequest->save();

      $purchaseOrder = new PurchaseOrder([
        'name' => Arr::get($attributes, 'name'),
        'purchase_order_no' => Arr::get($attributes, 'purchase_order_no')
          ? Arr::get($attributes, 'purchase_order_no')
          : env('COMPANY_ABBREVIATION', 'PO') . '-'
          . str_pad($purchaseRequest->id, 6, '0', STR_PAD_LEFT),
        'state' => Arr::get($attributes, 'state'),
        'description' => Arr::get($attributes, 'description'),
        'total_item_amount' => Arr::get($attributes, 'total_item_amount', 0),
        'total_item_discount' => Arr::get($attributes, 'total_item_discount', 0),
        'total_amount' => Arr::get($attributes, 'total_amount', 0),
        'total_amount_discount' => Arr::get($attributes, 'total_amount_discount', 0),
        'payable_amount' => Arr::get($attributes, 'payable_amount'),
        'terms' => Arr::get($attributes, 'terms')
          ? Arr::get($attributes, 'terms')
          : Supplier::select('terms')->where('id', Arr::get($attributes, 'supplier_id'))
          ->pluck('terms')->first(),
        'transaction_number_type' => Arr::get($attributes, 'transaction_number_type'),
        'transaction_number' => Arr::get($attributes, 'transaction_number'),
        'transaction_number_date' => Arr::get($attributes, 'transaction_number_date'),
        'mode_of_payment' => Arr::get($attributes, 'mode_of_payment'),
        'bank' => Arr::get($attributes, 'bank'),
        'check_number' => Arr::get($attributes, 'check_number'),
        'supplier_id' => Arr::get($attributes, 'supplier_id'),
        'supplier_receipt_type' => Arr::get($attributes, 'supplier_receipt_type'),
        'supplier_receipt_date' => Arr::get($attributes, 'supplier_receipt_date'),
        'purchase_request_id' => $purchaseRequest->id
      ]);
      $purchaseOrder->save();
      return $purchaseOrder;
    } catch (\Throwable $th) {
      DB::rollBack();
      throw ($th);
    }
  }

  public function calculatePurchaseOrderPayableAmount(PurchaseOrder $purchaseOrder)
  {
    $payableAmount = $purchaseOrder->receiptEntries()
      ->selectRaw('SUM(purchase_order_items.discounted_price * receipt_entries.received_quantity) as total_payable')
      ->value('total_payable') ?? 0;

    // Round to 2 decimal places to match database precision
    $payableAmount = round($payableAmount, 2);

    $purchaseOrder->update(['payable_amount' => $payableAmount]);

    return $purchaseOrder;
  }

  public function updateReceiptInventoryAmount(PurchaseOrder $purchaseOrder, float $totalAmount)
  {
    $insertBatch = object_get($purchaseOrder, 'receipt_entry_inventories_latest_batch', 0) + 1;
    DB::table('receipt_entry_inventories')->whereIn('id', $purchaseOrder->receipt_entry_inventory_ids_without_payable_transaction)
      ->update(['batch' => $insertBatch]);

    $purchaseOrder->receipt_inventory_amount += $totalAmount;
    $purchaseOrder->save();

    return $purchaseOrder;
  }
}
