<?php

namespace App\Http\Resources;

use App\Http\Resources\ItemResourceCollection;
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
            'item' => $this->when($this->relationLoaded('item'), new ItemResourceCollection($this->item), $this->item->name ?? null),
            'supplier' => $this->when($this->relationLoaded('supplier'), new SupplierResource($this->whenLoaded('supplier')), $this->supplier->name ?? null),
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }
}
