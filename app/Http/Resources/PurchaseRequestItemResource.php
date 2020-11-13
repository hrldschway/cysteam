<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseRequestItemResource extends JsonResource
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
            'medicine' => $this->medicine->name,
            'supplier' => $this->supplier->name,
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }
}
