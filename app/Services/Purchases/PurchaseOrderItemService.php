<?php

namespace App\Services\Purchases;

use App\Enums\PurchaseOrderItemState;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseRequestItem;
use App\Models\ReceiptEntry;
use App\Models\Size;
use App\Traits\DiscountTrait;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PurchaseOrderItemService
{
    use DiscountTrait;

    public function generatePurchaseOrderItem(PurchaseOrder $purchaseOrder, array $attributes)
    {
        try {
            DB::beginTransaction();
            $purchaseRequestItem = new PurchaseRequestItem([
                'purchase_request_id' => $purchaseOrder->purchase_request_id,
                'item_id' => Arr::get($attributes, 'item_id'),
                'supplier_id' => Arr::get($attributes, 'supplier_id'),
                'supplier_item_id' => Arr::get($attributes, 'supplier_item_id'),
                'quantity' => Arr::get($attributes, 'quantity'),
                'price' => Arr::get($attributes, 'price'),
                'discount_rate' => Arr::get($attributes, 'discount_rate', 0),
                'discount' => Arr::get($attributes, 'discount', 0),
                'discounted_price' => Arr::get($attributes, 'discounted_price', 0)
            ]);
            $purchaseRequestItem->save();

            foreach (json_decode(Arr::get($attributes, 'sizes'), true) ?? [] as $sizeAttrs) {
                if ($size = Size::find(Arr::get($sizeAttrs, 'id'))) {
                    $purchaseRequestItem->sizes()->attach(
                        $size,
                        ['total' => Arr::get($sizeAttrs, 'quantity', 1)]
                    );
                }
            }

            $purchaseOrderItem = new PurchaseOrderItem(
                $purchaseRequestItem->getAttributes()
            );
            $purchaseOrderItem->discounted_price = $purchaseOrderItem->price;
            $purchaseOrderItem->original_quantity = $purchaseOrderItem->quantity;
            $purchaseOrderItem->purchase_order_id = $purchaseOrder->id;
            $purchaseOrderItem->state = PurchaseOrderItemState::IN_PROGRESS;
            $purchaseOrderItem->save();

            foreach ($purchaseRequestItem->sizes as $size) {
                $purchaseOrderItem->sizes()->attach(
                    $size,
                    ['total' => object_get($size->pivot, 'total', 1)]
                );
            }

            $receiptEntry = new ReceiptEntry([
                'item_id' => $purchaseOrderItem->item_id,
                'purchase_order_item_id' => $purchaseOrderItem->id,
                'received_quantity' => 0,
                'balance' => $purchaseOrderItem->quantity,
                'cost_per_unit' => $purchaseOrderItem->discounted_price,
                'total_cost' => 0,
                'is_saved' => false
            ]);
            $receiptEntry->save();

            $this->calculatePurchaseDiscounts($purchaseOrder);
            DB::commit();
            return $purchaseOrderItem;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
