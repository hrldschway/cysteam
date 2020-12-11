<?php

namespace App\Http\Resources;

use App\Http\Resources\MedicineResource;
use App\Http\Resources\SupplierResource;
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
            'medicine' => $this->when($this->relationLoaded('medicine'), new MedicineResource($this->medicine), $this->medicine->name ?? null),
            'supplier' => $this->when($this->relationLoaded('supplier'), new SupplierResource($this->whenLoaded('supplier')), $this->supplier->name ?? null),
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }
}
