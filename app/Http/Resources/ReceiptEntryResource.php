<?php

namespace App\Http\Resources;

use App\Models\Item;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptEntryResource extends JsonResource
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
                'id' => $this->item_id,
                'name' => Item::select('name')
                    ->where('id', $this->item_id)
                    ->pluck('name')->first()
            ],
            'received_quantity' => $this->received_quantity,
            'balance' => $this->balance,
            'cost_per_unit' => $this->cost_per_unit,
            'total_cost' => $this->total_cost,
            'is_saved' => $this->is_saved
        ];
    }
}
