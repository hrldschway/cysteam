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
        return [
            'id' => $this->id,
            'item' => [
                'id' => $this->item_id,
                'name' => object_get($this->item, 'name', null)
            ],
            'original_quantity' => $this->original_quantity,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'discount_rate' => (float) $this->discount_rate,
            'discount' => (float) $this->discount,
            'discounted_price' => (float) $this->discounted_price,
            'state' => $this->state,
            'sizes' => $this->sizes
        ];
    }
}
