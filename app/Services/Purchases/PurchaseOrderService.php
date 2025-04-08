<?php

namespace App\Services\Purchases;

use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseRequestState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
  /**
   * Initialize a purchase request.
   * 
   * @param array $attributes
   * 
   * @return \App\Models\PurchaseRequest $purchaseRequest
   */
  private function initializePurchaseRequest(array $attributes): PurchaseRequest
  {
    return PurchaseRequest::create([
      'name' => Arr::get($attributes, 'name'),
      'state' => PurchaseRequestState::APPROVED,
      'description' => Arr::get($attributes, 'description'),
      'user_id' => object_get(auth()->user(), 'id'),
      'supplier_id' => Arr::get($attributes, 'supplier_id'),
      'volume' => Arr::get($attributes, 'volume'),
      'weight' => Arr::get($attributes, 'weight'),
    ]);
  }

  /**
   * Initialize purchase request items.
   * 
   * @param \App\Models\PurchaseRequest $purchaseRequest
   * @param array $items
   * 
   * @return \Illuminate\Database\Eloquent\Collection $purchaseRequestItems
   */
  private function initializePurchaseRequestItems(PurchaseRequest $purchaseRequest, array $items)
  {
    foreach ($items as $item) {
      $purchaseRequestItem = PurchaseRequestItem::create([
        'purchase_request_id' => $purchaseRequest->id,
        'item_id' => Arr::get($item, 'id'),
        'supplier_id' => Arr::get($item, 'supplier_id'),
        'supplier_item_id' => Arr::get($item, 'supplier_item_id'),
        'quantity' => Arr::get($item, 'quantity', 0),
        'price' => Arr::get($item, 'price', 0),
        'discount' => Arr::get($item, 'discount', 0),
        'discount_rate' => Arr::get($item, 'discount_rate', 0),
        'discounted_price' => Arr::get($item, 'discounted_price', 0),
      ]);

      $this->attachSizes($purchaseRequestItem, Arr::get($item, 'sizes', []));
    }
    return PurchaseRequestItem::where('purchase_request_id', $purchaseRequest->id)->get();
  }

  /**
   * Initialize a purchase order.
   * 
   * @param \App\Models\PurchaseRequest $purchaseRequest
   * @param array $attributes
   * 
   * @return \App\Models\PurchaseOrder $purchaseOrder
   */
  private function initializePurchaseOrder(PurchaseRequest $purchaseRequest, array $attributes)
  {
    return PurchaseOrder::create([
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
  }

  /**
   * Initialize purchase order items.
   * 
   * @param \App\Models\PurchaseOrder $purchaseOrder
   * @param \Illuminate\Database\Eloquent\Collection $purchaseRequestItems
   * 
   * @return \Illuminate\Database\Eloquent\Collection $purchaseOrderItems
   */
  private function initializePurchaseOrderItems(PurchaseOrder $purchaseOrder, Collection $purchaseRequestItems)
  {
    foreach ($purchaseRequestItems as $purchaseRequestItem) {
      $purchaseOrderItem = PurchaseOrderItem::create([
        'item_id' => $purchaseRequestItem->item_id,
        'purchase_order_id' => $purchaseOrder->id,
        'supplier_item_id' => $purchaseRequestItem->supplier_item_id,
        'original_quantity' => $purchaseRequestItem->quantity,
        'quantity' => $purchaseRequestItem->quantity,
        'price' => $purchaseRequestItem->price,
        'selling_price' => $purchaseRequestItem->item->price_with_tax,
        'discount' => $purchaseRequestItem->discount,
        'discount_rate' => $purchaseRequestItem->discount_rate,
        'discounted_price' => $purchaseRequestItem->discounted_price,
        'state' => PurchaseOrderItemState::COMPLETED()
      ]);

      $this->attachSizes(
        $purchaseOrderItem,
        json_decode(json_encode(
          DB::table('purchase_request_item_size')
            ->select('size_id as id', 'total')->get()
        ), true)
      );
    }
    return PurchaseOrderItem::where('purchase_order_id', $purchaseOrder->id)->get();
  }

  /**
   * Attach sizes to a polymorphic model
   *
   * @param Model $sourceModel
   * @param array $sizes
   */
  private function attachSizes(Model $sourceModel, array $sizes): void
  {
    if (empty($sizes)) {
      return;
    }

    $pivotData = collect($sizes)->mapWithKeys(function ($size) {
      return [Arr::get($size, 'id') => ['total' => Arr::get($size, 'total', 0)]];
    })->toArray();

    $sourceModel->sizes()->attach($pivotData);
  }

  /**
   * Create a purchase order.
   * 
   * @param array $attributes
   * 
   * @return \App\Models\PurchaseOrder $purchaseOrder
   */
  public function createPurchaseOrder(array $attributes)
  {
    return DB::transaction(function () use ($attributes) {
      $purchaseRequest = $this->initializePurchaseRequest($attributes);

      $purchaseRequestItems = $this->initializePurchaseRequestItems($purchaseRequest, Arr::get($attributes, 'items'));

      $purchaseOrder = $this->initializePurchaseOrder($purchaseRequest, $attributes);

      $this->initializePurchaseOrderItems($purchaseOrder, $purchaseRequestItems);

      return $purchaseOrder;
    });
  }

  /**
   * Generate a purchase order. (For version 1 of the API)
   * 
   * @param array $attributes
   * 
   * @return \App\Models\PurchaseOrder $purchaseOrder
   */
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
}
