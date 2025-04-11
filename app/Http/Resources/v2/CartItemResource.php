<?php

namespace App\Http\Resources\v2;

use App\Models\Item;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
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
      'quantity' => (float) $this->quantity,
      'price' => (float) $this->price,
      'sizes' => SizeResource::collection($this->sizes)
    ];
  }
}
