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
            "user" => $this->when($this->relationLoaded('user'), new UserResource($this->user), $this->user->name ?? null),
            "customer" => $this->when($this->relationLoaded('customer'), new CustomerResource($this->customer), $this->customer->personnel_name ?? null),
            'reference_number' => $this->reference_number,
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
            "cart_items" => $this->whenLoaded('cartItems'),
        ];
    }
}
