<?php

namespace App\Http\Resources;

use App\Models\Item;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class InventoryResource extends JsonResource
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
            'item' => [
                'id' => object_get($this->item, 'id', null),
                'name' => object_get($this->item, 'name', null),
                'item_code' => object_get($this->item, 'item_code', null)
            ],
            'quantity' => $this->quantity,
            'lot_number' => $this->lot_number,
            'expiration_at' => $this->expiration_at ? Carbon::parse($this->expiration_at)->format('F j, Y') : null,
            'purchase_price' => $this->purchase_price,
            'purchase_date' => $this->purchase_date ? Carbon::parse($this->purchase_date)->format('F j, Y') : null,
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->format('F j, Y') : null,
        ];
    }
}
