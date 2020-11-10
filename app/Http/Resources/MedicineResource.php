<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicineResource extends JsonResource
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
            "id" => $this->id,
            "name" => $this->name,
            "generic_name" => $this->generic_name,
            "effects" => $this->effects,
            "price" => $this->item_price,
            "costing_method" => $this->costing_method,
            "is_prescribed" => $this->is_prescribed,
            "created_at" => date('F j, Y H:i:s A', strtotime($this->created_at)),
            "updated_at" => date('F j, Y H:i:s A', strtotime($this->updated_at)),
        ];
    }
}
