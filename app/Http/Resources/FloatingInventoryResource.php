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
            'cart_id' => $this->cart_id,
            'cart_item_id' => $this->cart_item_id,
            'item_id' => $this->item_id,
            'quantity' => $this->quantity,
            'is_item_ingredient' => $this->is_item_ingredient,
            'is_modifier_item' => $this->is_modifier_item,
        ];
    }
}
