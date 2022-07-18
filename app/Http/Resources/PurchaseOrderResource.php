<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseOrderResource extends JsonResource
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
            'description' => $this->description,
            'purchase_order_no' => $this->purchase_order_no,
            'state' => $this->state,
            'total_amount' => $this->total_amount,
            'payable_amount' => $this->payable_amount,
            'terms' => $this->terms,
            'mode_of_payment' => $this->mode_of_payment,
            'due_date' => $this->due_date,
            'supplier' => [
                'id' => $this->supplier_id,
                'name' => object_get($this->supplier, 'name', null)
            ],
            'is_paid' => $this->is_paid,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
