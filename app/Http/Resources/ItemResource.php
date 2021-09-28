<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'brand_id' => $this->brand_id,
            'section_id' => $this->section_id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'item_code' => $this->item_code,
            'box_code' => $this->box_code,
            'package_code' => $this->package_code,
            'generic_name' => $this->generic_name,
            'effects' => $this->effects,
            'price' => $this->price,
            'costing_method' => $this->costing_method,
            'is_prescribed' => $this->is_prescribed,
            'reorder_point' => $this->reorder_point,
            'unit_of_measurement' => $this->unit_of_measurement,
            'duration_before_expiration' => $this->duration_before_expiration,
            'item_type' => $this->item_type,
            'is_display_pos' => $this->is_display_pos,
            'is_promo' => $this->is_promo,
            'is_available' => $this->is_available,
            'description' => $this->description,
        ];
    }
}
