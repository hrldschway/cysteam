<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'company' => $this->company,
            'name' => $this->name,
            'address' => $this->address,
            'street' => $this->street,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'tin' => $this->tin,
            'payment_terms' => $this->payment_terms,
            'mode_of_payment' => $this->mode_of_payment,
            'is_key_account' => $this->is_key_account ?? 0,
            'credit_limit' => $this->credit_limit ?? 0,
            'points' => $this->points ?? 0,
            'images' => $this->whenLoaded('images')
        ];
    }
}
