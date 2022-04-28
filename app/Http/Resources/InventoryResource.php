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
            'item_id' => $this->item_id,
            'item_name' => object_get(Item::select('name')->first(), 'name', null),
            'quantity' => $this->quantity,
            'lot_number' => $this->lot_number,
            'expiration_at' => $this->expiration_at ? Carbon::parse($this->expiration_at)->format('F j, Y') : null,
            'item' => $this->whenLoaded('item'),
        ];
    }
}
