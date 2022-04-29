<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryValuationResource extends JsonResource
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
            'name' => $this->name_with_brand,
            'in_stock' => $this->in_stock,
            'average_cost' => $this->average_cost,
            'selling_price' => $this->price_with_tax,
            'inventory_value' => $this->inventory_value,
            'retail_value' => $this->retail_value,
            'potential_value' => $this->potential_profit,
            'margin' => $this->margin,
        ];
    }
}
