<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TruckingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'trucking_id' => $this->trucking_id,
            "description" => $this->description,
            "payment_type" => $this->payment_type,
            "quantity" => $this->quantity,
            "cash" => $this->cash,
            "change" => $this->change,
            "discount" => $this->discount,
            "gross_sales" => $this->gross_sales,
            "vatable_sales" => $this->vatable_sales,
            "vat_amount" => $this->vat_amount,
            "state" => $this->state,
            "trucking_state" => $this->trucking_state,
            "created_at" => date('F j, Y', strtotime($this->created_at)),
            "updated_at" => date('F j, Y', strtotime($this->updated_at)),
            "user" => $this->whenLoaded('user'),
            "customer" => $this->whenLoaded('customer'),
            "cart_items" => $this->whenLoaded('cartItems'),
        ];
    }
}
