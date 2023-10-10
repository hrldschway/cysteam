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
            'purchase_request_id' => $this->purchase_request_id,
            'name' => $this->name,
            'description' => $this->description,
            'purchase_order_no' => $this->purchase_order_no,
            'state' => $this->state,
            'total_item_amount' => (float) $this->total_item_amount,
            'total_item_discount' => (float) $this->total_item_discount,
            'total_amount_discount' => (float) $this->total_amount_discount,
            'total_ordered_amount' => (float) $this->total_ordered_amount,
            'total_received_amount' => (float) ($this->is_finalized ? $this->total_amount : 0),
            'payable_amount' => (float) $this->payable_amount,
            'terms' => $this->terms,
            'transaction_number_type' => $this->transaction_number_type,
            'transaction_number' => $this->transaction_number,
            'transaction_number_date' => $this->transaction_number_date,
            'mode_of_payment' => $this->mode_of_payment,
            'bank' => $this->bank,
            'check_number' => $this->check_number,
            'due_date' => $this->due_date,
            'supplier' => [
                'id' => $this->supplier_id,
                'name' => object_get($this->supplier, 'name', null)
            ],
            'supplier_receipt_type' => $this->supplier_receipt_type,
            'supplier_receipt_date' => $this->supplier_receipt_date,
            'is_paid' => $this->is_paid,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
