<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $orderedItemSizes = collect($this->sizes()
            ->selectRaw('sizes.id as id')
            ->selectRaw('sizes.unit_of_measurement')
            ->selectRaw('purchase_order_item_size.total')
            ->get()->toArray());

        if ($this->piece_quantity) {
            $orderedItemSizes = $orderedItemSizes->push(
                ['unit_of_measurement' => 'PC', 'total' => $this->piece_quantity]
            );
        }
        return [
            'id' => $this->id,
            'item' => [
                'id' => $this->item_id,
                'name' => object_get($this->item, 'name', null)
            ],
            'original_quantity' => (float) $this->original_quantity,
            'quantity' => (float) $this->quantity,
            'price' => (float) $this->price,
            'discount_rate' => (float) $this->discount_rate,
            'discount' => (float) $this->discount,
            'discounted_price' => (float) $this->discounted_price,
            'state' => $this->state,
            'sizes' => $this->sizes,
            'cost_per_unit' => (float) object_get($this->receiptEntry, 'cost_per_unit'),
            'total_cost' => (float) object_get($this->receiptEntry, 'total_cost'),
            'ordered_quantity' => $orderedItemSizes,
            'received_quantity' => (float) object_get($this->receiptEntry, 'received_quantity'),
            'is_saved' => (bool) object_get($this->receiptEntry, 'is_saved', false)
        ];
    }
}
