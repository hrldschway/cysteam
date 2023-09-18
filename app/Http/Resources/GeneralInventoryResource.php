<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GeneralInventoryResource extends JsonResource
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
            'user_id' => $this->user_id,
            'item_id' => $this->item_id,
            'source' => preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($this->source_type)),
            'source_type' => $this->source_type,
            'source_id' => $this->source_id,
            'date' => $this->date,
            'reference_number' => $this->reference_number,
            'remarks' => $this->remarks,
            'debit' => (float) $this->debit,
            'credit' => (float) $this->credit
        ];
    }
}
