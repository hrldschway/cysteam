<?php

namespace App\Http\Resources\v2;

use Illuminate\Http\Resources\Json\JsonResource;

class SizeResource extends JsonResource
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
      'name' => $this->name,
      'unit_of_measurement' => $this->unit_of_measurement,
      'quantity' => (float) $this->quantity,
      'width' => $this->when($this->width, $this->width),
      'height' => $this->when($this->height, $this->height),
      'length' => $this->when($this->length, $this->length),
      'weight' => $this->when($this->weight, $this->weight),
      'total' => (float) $this->pivot->total,
      'total_quantity' => (float) $this->total_quantity,
    ];
  }
}
