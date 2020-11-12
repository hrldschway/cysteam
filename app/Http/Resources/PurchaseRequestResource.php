<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseRequestResource extends JsonResource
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
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'state'       => $this->state,
            'created_at'  => date('F j, Y H:i:s A', strtotime($this->created_at)),
            'updated_at'  => date('F j, Y H:i:s A', strtotime($this->updated_at)),
        ];
    }
}
