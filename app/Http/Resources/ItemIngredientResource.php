<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemIngredientResource extends JsonResource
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
            'variant' => [
                'id' => object_get($this->itemVariant->variant, 'id', null),
                'name' => object_get($this->itemVariant->variant, 'name', null),
                'acronym' => object_get($this->itemVariant->variant, 'acronym', null)
            ],
            'ingredient' => [
                'id' => object_get($this->ingredient, 'id', null),
                'name' => object_get($this->ingredient, 'name', null)
            ],
            'quantity' => $this->quantity,
            'cost' => $this->cost,
            'unit_of_measurement' => $this->unit_of_measurement,
        ];
    }
}
