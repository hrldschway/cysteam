<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FloatingInventoryResource extends JsonResource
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
            'cart' => object_get($this->cart, 'reference_number', null),
            'cartItem' => [
                'id' => object_get($this->cartItem, 'id', null),
                'cost' => object_get($this->cartItem, 'cost', null)
            ],
            'item' => object_get($this->item, 'name', null),
            'quantity' => $this->quantity,
            'is_item_ingredient' => $this->is_item_ingredient,
            'is_modifier_item' => $this->is_modifier_item,
            'created_at' => $this->created_at,
        ];
    }
}
