<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryWithdrawalResource extends JsonResource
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
            'employee' => [
                'id' => $this->employee_id,
                'name' => object_get($this->employee, 'fullname', null)
            ],
            'description' => $this->description,
            'is_submitted' => $this->is_submitted,
            'items_count' => $this->inventoryWithdrawalItems()->count(),
        ];
    }
}
