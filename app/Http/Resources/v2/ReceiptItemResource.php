<?php

namespace App\Http\Resources\v2;

use App\Models\Item;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptItemResource extends JsonResource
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
      'item' => Item::select('name')->where('id', $this->item_id)->pluck('name')->first(),
      'unit_of_measurement' => $this->unit_of_measurement,
      'size_quantity' => (float) $this->size_quantity,
      'quantity' => (float) $this->quantity,
      'total_quantity' => (float) $this->size_quantity * (float) $this->quantity,
      'price' => (float) $this->price,
    ];
  }
}
